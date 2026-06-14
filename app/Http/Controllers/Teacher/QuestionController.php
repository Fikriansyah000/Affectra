<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuestionRequest;
use App\Models\AssessmentQuestion;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * List all assessment questions.
     */
    public function index()
    {
        $questions = AssessmentQuestion::ordered()->get();

        $refleksiQuestions = $questions->where('tahap', 'refleksi');
        $afektifQuestions = $questions->where('tahap', 'afektif');

        return view('teacher.questions', compact('questions', 'refleksiQuestions', 'afektifQuestions'));
    }

    /**
     * Store a new assessment question.
     */
    public function store(StoreQuestionRequest $request)
    {
        AssessmentQuestion::create($request->validated());

        return back()->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    /**
     * Update an existing question.
     */
    public function update(Request $request, $id)
    {
        $question = AssessmentQuestion::findOrFail($id);

        $validated = $request->validate([
            'pertanyaan' => 'required|string',
            'contoh_penyampaian' => 'nullable|string',
            'tahap' => 'required|in:refleksi,afektif',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $question->update($validated);

        return back()->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    /**
     * Soft-delete a question.
     */
    public function destroy($id)
    {
        $question = AssessmentQuestion::findOrFail($id);
        $question->delete();

        return back()->with('success', 'Pertanyaan berhasil dihapus.');
    }

    /**
     * Toggle question active/inactive.
     */
    public function toggleActive($id)
    {
        $question = AssessmentQuestion::findOrFail($id);
        $question->update(['is_active' => !$question->is_active]);

        $status = $question->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Pertanyaan berhasil {$status}.");
    }
}
