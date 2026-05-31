<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StudyNote;
use Illuminate\Http\Request;

class StudyNoteController extends Controller
{
    public function index(Request $request)
    {
        $query = StudyNote::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('category', 'like', '%' . $request->search . '%')
                    ->orWhere('summary', 'like', '%' . $request->search . '%')
                    ->orWhere('content', 'like', '%' . $request->search . '%')
                    ->orWhere('memo', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->category) {
            $query->where('category', $request->category);
        }

        return response()->json(
            $query->latest()->paginate(10)
        );
    }

    public function store(Request $request)
    {
        $studyNote = StudyNote::create([
            'title' => $request->title,
            'category' => $request->category,
            'summary' => $request->summary,
            'content' => $request->content,
            'example_code' => $request->example_code,
            'memo' => $request->memo,
            'image_data' => $request->image_data,
        ]);

        return response()->json($studyNote, 201);
    }

    public function show(StudyNote $studyNote)
    {
        return response()->json($studyNote);
    }

    public function update(Request $request, StudyNote $studyNote)
    {
        $studyNote->update([
            'title' => $request->title,
            'category' => $request->category,
            'summary' => $request->summary,
            'content' => $request->content,
            'example_code' => $request->example_code,
            'memo' => $request->memo,
            'image_data' => $request->image_data,
        ]);

        return response()->json($studyNote);
    }

    public function destroy(StudyNote $studyNote)
    {
        $studyNote->delete();

        return response()->json([
            'message' => '削除しました',
        ]);
    }
}
