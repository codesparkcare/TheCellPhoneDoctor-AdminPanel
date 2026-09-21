<?php

namespace App\Services\Admin;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Faq;
use Illuminate\Database\Eloquent\Model;

class FaqService
{


    public function getAllFaq()
    {
        return Faq::all();
    }

    public function store($data)
    {

        $status = $data['status'] ?? '1';
        $faq = Faq::updateOrCreate(

            [
                'question' => $data['question'],
                'answer' => $data['answer'],
                'sequence' => $data['sequence'],
                'status' => $status,
            ]
        );
        return $faq;
    }

    public function updateFaq($id, $data)
    {
        $status = $data['status'] ?? 'active';
        $faq = Faq::updateOrCreate(
            ['id' => $id],

            [
                'question' => $data['question'],
                'answer' => $data['answer'],
                'sequence' => $data['sequence'],
                'status' => $status,
            ]
        );

        return $faq;
    }

    public function deleteFaq($id)
    {
        Faq::where('id', $id)->delete();

        return $id;
    }
}
