<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RuangMateri;
use App\Models\Quiz;
use App\Models\SubMateri;
use App\Models\QuizResult;

class MatapelajaranController extends Controller
{
    public function index()
    {
        $materis = RuangMateri::withCount('subMateris')
                    ->orderBy('created_at', 'desc')
                    ->get();
        return view('frontend.mahasiswa.matapelajaran.index', compact('materis'));
    }
    public function show($id)
    {
        $materi = RuangMateri::with(['subMateris' => function($query) {
            $query->orderBy('urutan', 'asc');
        }])->findOrFail($id);

        return view('frontend.mahasiswa.matapelajaran.show', compact('materi'));
    }
    public function belajar($materi_id, $id) 
    {
        $subMateri = SubMateri::with(['quizzes', 'ruangMateri'])->findOrFail($id);

        if (auth()->check()) {
            auth()->user()->subMaterisSelesai()->syncWithoutDetaching([$id]);
        }
        
        $allSub = SubMateri::where('ruang_materi_id', $materi_id)
                            ->orderBy('urutan', 'asc')
                            ->get();

        // AMBIL HASIL KUIS SISWA JIKA SUDAH PERNAH MENGERJAKAN
        $quizResult = null;
        if (auth()->check()) {
            $quizResult = QuizResult::where('user_id', auth()->id())
                ->where('sub_materi_id', $id)
                ->first();
        }

        return view('frontend.mahasiswa.matapelajaran.belajar', compact('subMateri', 'allSub', 'quizResult'));
    }

    // METHOD BARU UNTUK MENYIMPAN NILAI SISWA VIA AJAX
    public function submitQuiz(Request $request, $materi_id, $id)
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Silakan login terlebih dahulu.'], 401);
        }

        $userId = auth()->id();

        // Cek apakah siswa sudah pernah mengerjakan
        $existingResult = QuizResult::where('user_id', $userId)
            ->where('sub_materi_id', $id)
            ->first();

        if ($existingResult) {
            return response()->json([
                'success' => false, 
                'message' => 'Anda sudah pernah mengerjakan kuis ini.'
            ], 400);
        }

        $subMateri = SubMateri::with('quizzes')->findOrFail($id);
        $userAnswers = $request->input('answers', []); // format: [quiz_id => pilihan]

        $totalQuestions = $subMateri->quizzes->count();
        $totalCorrect = 0;

        foreach ($subMateri->quizzes as $quiz) {
            if (isset($userAnswers[$quiz->id])) {
                // Cocokkan jawaban siswa dengan kunci_jawaban (A, B, C, D)
                if (strtoupper($userAnswers[$quiz->id]) === strtoupper($quiz->kunci_jawaban)) {
                    $totalCorrect++;
                }
            }
        }

        $totalWrong = $totalQuestions - $totalCorrect;
        $score = $totalQuestions > 0 ? round(($totalCorrect / $totalQuestions) * 100) : 0;

        // Simpan nilai ke tabel quiz_results
        $result = QuizResult::create([
            'user_id' => $userId,
            'sub_materi_id' => $id,
            'score' => $score,
            'total_correct' => $totalCorrect,
            'total_wrong' => $totalWrong,
        ]);

        return response()->json([
            'success' => true,
            'score' => $score,
            'total_correct' => $totalCorrect,
            'total_wrong' => $totalWrong,
            'message' => 'Kuis berhasil dikirim!'
        ]);
    }
}
