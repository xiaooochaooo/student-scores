<?php

namespace App\Http\Controllers;

use App\Models\Scorename;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // 列表页面（与 ScoreController 共用）
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');

        if ($keyword) {
            $scores = Scorename::where('name', 'like', "%{$keyword}%")->paginate(8);
            $scores->appends(['keyword' => $keyword]);
        } else {
            $scores = Scorename::paginate(8);
        }

        return view('scores.index', compact('scores', 'keyword'));
    }

    // 添加记录
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'score' => 'required|numeric|min:0|max:100'
        ]);

        Scorename::create([
            'name' => $request->name,
            'score' => $request->score
        ]);

        $keyword = $request->input('keyword');
        return redirect("/scores" . ($keyword ? "?keyword=" . urlencode($keyword) : ''));
    }

    // 更新记录
    public function update(Request $request, $id)
    {
        $student = Scorename::findOrFail($id);

        $request->validate([
            'score' => 'required|numeric|min:0|max:100'
        ]);

        $student->update([
            'score' => $request->score
        ]);

        $keyword = $request->input('keyword');
        return redirect("/scores" . ($keyword ? "?keyword=" . urlencode($keyword) : ''));
    }

    // 删除记录
    public function destroy(Request $request, $id)
    {
        $student = Scorename::findOrFail($id);
        $student->delete();

        $keyword = $request->input('keyword');
        return redirect("/scores" . ($keyword ? "?keyword=" . urlencode($keyword) : ''));
    }
}
