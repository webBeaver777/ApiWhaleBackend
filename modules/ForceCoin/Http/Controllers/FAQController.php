<?php

namespace Modules\ForceCoin\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Modules\ForceCoin\Models\FAQ;
use Modules\Translation\Models\Translation;

class FAQController extends BaseController
{
    public function index(): JsonResponse
    {
        // Fetch all FAQs and their IDs
        $faqs = FAQ::all();
        $faqIds = $faqs->pluck('id')->toArray();

        // Fetch translations for all FAQs in one query
        $translations = Translation::query()
            ->whereIn('translatable_id', $faqIds)
            ->where('translatable_type', 'forcecoin_faq')
            ->get()
            ->groupBy('translatable_id');

        // Prepare data
        $data = $faqs->map(function ($faq) use ($translations) {
            // Fetch translations for the current FAQ
            $faqTranslations = $translations->get($faq->id, collect());

            // Map translations to fields
            $questions = $faqTranslations->where('field', 'question')->values()->all();
            $answers = $faqTranslations->where('field', 'answer')->values()->all();

            return [
                'id' => $faq->id,
                'question' => $questions,  // Return an array of questions
                'answer' => $answers,      // Return an array of answers
            ];
        });

        return response()->json($data);
    }
}
