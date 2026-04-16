<?php

namespace App\Http\Controllers;

use App\Models\documentation;
use App\Models\bookingrequst;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DocumentController extends Controller
{
    // رابط الـ Python API
    private string $ocrApiUrl = 'http://localhost:5000/extract';

    /**
     * عرض صفحة رفع الوثائق
     */
    public function showUploadForm()
    {
        $user = Auth::user();

        $activeBookingRequest = bookingrequst::where('user_id', $user->id)
            ->whereIn('statusbooking', ['pending', 'accept'])
            ->latest()
            ->first();

        if (!$activeBookingRequest) {
            return redirect()->route('booking.create');
        }

        $uploadedDocuments = documentation::where('user_id', $user->id)
            ->where('bookingrequsts_id', $activeBookingRequest->id)
            ->get();

        return view('documents.upload', compact('activeBookingRequest', 'uploadedDocuments'));
    }

    /**
     * رفع الوثائق مع OCR للهوية
     */
    public function uploadDocuments(Request $request)
    {
        $validated = $request->validate([
            'documents.*.type' => ['required', 'string'],
            'documents.*.file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'booking_request_id' => ['required', 'exists:bookingrequsts,id'],
        ], [
            'documents.*.file.required' => 'الملف مطلوب',
            'documents.*.file.mimes'    => 'الملف يجب أن يكون من نوع: PDF, JPG, PNG',
            'documents.*.file.max'      => 'حجم الملف يجب ألا يتجاوز 5 ميجابايت',
        ]);

        $user = Auth::user();

        foreach ($validated['documents'] as $doc) {

            // حفظ الملف
            $filePath = $doc['file']->store('documents/' . $user->id, 'public');

            // بيانات OCR افتراضية
            $ocrData = [
                'ocr_full_name'        => null,
                'ocr_family_name'      => null,
                'ocr_national_id'      => null,
                'ocr_confidence'       => null,
                'ocr_confidence_label' => null,
                'ocr_confidence_color' => null,
                'ocr_raw_text'         => null,
            ];

            // تشغيل OCR فقط على صور الهوية
            if (
                in_array($doc['type'], ['national_id1', 'national_id2', 'passport']) &&
                in_array($doc['file']->getClientOriginalExtension(), ['jpg', 'jpeg', 'png'])
            ) {
                $ocrData = $this->extractOcrData($doc['file']);
            }

            // حفظ الوثيقة مع بيانات OCR
            documentation::create([
                'user_id'              => $user->id,
                'bookingrequsts_id'    => $validated['booking_request_id'],
                'DocumentType'         => $doc['type'],
                'filePath'             => $filePath,
                'ocr_full_name'        => $ocrData['ocr_full_name'],
                'ocr_family_name'      => $ocrData['ocr_family_name'],
                'ocr_national_id'      => $ocrData['ocr_national_id'],
                'ocr_confidence'       => $ocrData['ocr_confidence'],
                'ocr_confidence_label' => $ocrData['ocr_confidence_label'],
                'ocr_confidence_color' => $ocrData['ocr_confidence_color'],
                'ocr_raw_text'         => $ocrData['ocr_raw_text'],
            ]);
        }

        return redirect()
            ->route('dashboard')
            ->with('success', 'تم رفع الوثائق بنجاح');
    }

    /**
     * إرسال الصورة لـ Python API واستخراج البيانات
     */
    private function extractOcrData($file): array
    {
        $empty = [
            'ocr_full_name'        => null,
            'ocr_family_name'      => null,
            'ocr_national_id'      => null,
            'ocr_confidence'       => null,
            'ocr_confidence_label' => null,
            'ocr_confidence_color' => null,
            'ocr_raw_text'         => null,
        ];

        try {
            $response = Http::timeout(60)
                ->attach('image', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                ->post($this->ocrApiUrl);

            if (!$response->successful()) {
                Log::warning('OCR API returned error: ' . $response->status());
                return $empty;
            }

            $body = $response->json();

            if (!isset($body['success']) || !$body['success']) {
                Log::warning('OCR extraction failed: ' . ($body['error'] ?? 'unknown'));
                return $empty;
            }

            $data = $body['data'];

            // حساب تصنيف الثقة ولونه
            $confidence     = $data['confidence'] ?? null;
            $confidenceLabel = null;
            $confidenceColor = null;

            if ($confidence !== null) {
                if ($confidence >= 80) {
                    $confidenceLabel = 'دقة عالية';
                    $confidenceColor = 'green';
                } elseif ($confidence >= 60) {
                    $confidenceLabel = 'دقة متوسطة';
                    $confidenceColor = 'yellow';
                } else {
                    $confidenceLabel = 'دقة منخفضة';
                    $confidenceColor = 'red';
                }
            }

            // ملاحظة: الـ API الجديد بيرجع last_name بدل family_name
            $firstName  = $data['first_name'] ?? null;
            $lastName   = $data['last_name']  ?? null;
            $fullName   = $data['full_name']  ?? null;

            // إذا ما رجع full_name، نركبه من first + last
            if (!$fullName && $firstName) {
                $fullName = $lastName ? "{$firstName} {$lastName}" : $firstName;
            }

            // معلومات اكتمال الرقم الوطني
            $nationalId         = $data['national_id']          ?? null;
            $nationalIdComplete = $data['national_id_complete'] ?? true;
            $nationalIdNote     = $data['national_id_note']     ?? null;

            // إذا الرقم ناقص، أضف ملاحظة للـ raw_text
            $rawText = $data['raw_text'] ?? null;
            if ($nationalId && !$nationalIdComplete && $nationalIdNote) {
                $rawText = "⚠️ {$nationalIdNote}\n\n" . $rawText;
            }

            return [
                'ocr_full_name'        => $fullName,
                'ocr_family_name'      => $lastName,   // النسبة
                'ocr_national_id'      => $nationalId,
                'ocr_confidence'       => $confidence,
                'ocr_confidence_label' => $confidenceLabel,
                'ocr_confidence_color' => $confidenceColor,
                'ocr_raw_text'         => $rawText,
            ];

        } catch (\Exception $e) {
            Log::error('OCR API connection failed: ' . $e->getMessage());
            return $empty;
        }
    }

    /**
     * حذف وثيقة
     */
    public function deleteDocument($id)
    {
        $document = documentation::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        Storage::disk('public')->delete($document->filePath);
        $document->delete();

        return back()->with('success', 'تم حذف الوثيقة بنجاح');
    }
}
