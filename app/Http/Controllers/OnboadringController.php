<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFamilyMemberRequest;

class OnboadringController extends Controller
{
    // form送信された内容をDBに登録する
    public function store(StoreFamilyMemberRequest $request)
    {
        // バリデーション済みリクエストの受け取り
        $validated = $request->validated();
        // DB保存
        // リダイレクト
        return redirect()->route('onboarding.index', ['step' => 2]);
    }
    // 家族メンバーの編集画面にアクセスされたら編集form画面で、そのメンバーの情報を表示させておく
    // 家族メンバーの編集が終わったらDBデータを更新する
}
