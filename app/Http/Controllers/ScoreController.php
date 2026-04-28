<?php

namespace App\Http\Controllers;

use App\Models\Scorename;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    // 列表页面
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
        // 检查是否是 AJAX 请求
        if ($request->ajax() || $request->wantsJson()) {
            try {
                $request->validate([
                    'name' => 'required|string|max:255',
                    'score' => 'required|numeric|min:0|max:100'
                ]);

                Scorename::create([
                    'name' => $request->name,
                    'score' => $request->score
                ]);

                return response()->json([
                    'success' => true,
                    'message' => '添加成功'
                ]);
            } catch (\Illuminate\Validation\ValidationException $e) {
                return response()->json([
                    'success' => false,
                    'message' => $e->validator->errors()->first()
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => '添加失败'
                ]);
            }
        }

        // 普通表单提交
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
        // 处理 AJAX 请求
        if ($request->ajax() || $request->wantsJson()) {
            try {
                $student = Scorename::where('id', $id)->firstOrFail();

                // 验证所有传入的数据
                $validatedData = $request->validate([
                    'score' => 'required|numeric|min:0|max:100'
                ]);

                $student->update([
                    'score' => $validatedData['score']
                ]);

                return response()->json([
                    'success' => true,
                    'message' => '更新成功'
                ]);
            } catch (\Illuminate\Validation\ValidationException $e) {
                return response()->json([
                    'success' => false,
                    'message' => $e->validator->errors()->first()
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => '更新失败: ' . $e->getMessage()
                ]);
            }
        }

        // 处理普通表单提交
        try {
            $student = Scorename::where('id', $id)->firstOrFail();

            // 检查是否有 _method 字段
            if ($request->has('_method') && $request->_method === 'PUT') {
                // 这是 PUT 请求被伪装成 POST
                $validatedData = $request->validate([
                    'score' => 'required|numeric|min:0|max:100'
                ]);
                $student->update([
                    'score' => $validatedData['score']
                ]);
            } else {
                // 直接验证和更新
                $validatedData = $request->validate([
                    'score' => 'required|numeric|min:0|max:100'
                ]);
                $student->update([
                    'score' => $validatedData['score']
                ]);
            }

            $keyword = $request->input('keyword');
            return redirect("/scores" . ($keyword ? "?keyword=" . urlencode($keyword) : ''));
        } catch (\Exception $e) {
            return back()->with('error', '更新失败: ' . $e->getMessage());
        }
    }

    // 删除记录
    public function destroy(Request $request, $id)
    {
        // 检查是否是 AJAX 请求
        if ($request->ajax() || $request->wantsJson()) {
            try {
                $student = Scorename::findOrFail($id);
                $student->delete();

                return response()->json([
                    'success' => true,
                    'message' => '删除成功'
                ]);
            } catch (\Illuminate\Validation\ValidationException $e) {
                return response()->json([
                    'success' => false,
                    'message' => $e->validator->errors()->first()
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => '删除失败'
                ]);
            }
        }

        // 普通表单提交
        $student = Scorename::findOrFail($id);
        $student->delete();

        $keyword = $request->input('keyword');
        return redirect("/scores" . ($keyword ? "?keyword=" . urlencode($keyword) : ''));
    }
}