<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductQuestion;
use Illuminate\Http\Request;

class AdminQuestionController extends Controller
{
    public function index()
    {
        $questions = ProductQuestion::with('product')
            ->latest()
            ->paginate(25);

        return view('admin.questions.index', compact('questions'));
    }

    public function answer(Request $request, ProductQuestion $question)
    {
        $request->validate([
            'answer' => ['required', 'string', 'max:2000'],
        ]);

        $question->update([
            'answer'      => $request->answer,
            'is_answered' => true,
        ]);

        return back()->with('success', 'Answer saved.');
    }

    public function approve(ProductQuestion $question)
    {
        $question->update(['is_approved' => !$question->is_approved]);

        return back()->with('success', $question->is_approved ? 'Question approved.' : 'Question unapproved.');
    }

    public function destroy(ProductQuestion $question)
    {
        $question->delete();

        return back()->with('success', 'Question deleted.');
    }
}
