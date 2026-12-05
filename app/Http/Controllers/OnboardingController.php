<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFamilyMemberRequest;
use App\Models\FamilyMember;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    // オンボーディングの画面表示
    public function index(Request $request): View
    {
        // ログインユーザーに紐づく家族メンバーを取得
        $members = $request->user()->family_members()->get();

        return view('onboarding.index', compact('members'));
    }

    // form送信された内容をDBに登録する
    public function store(StoreFamilyMemberRequest $request)
    {
        // バリデーション済みリクエストの受け取り
        $validated = $request->validated();
        // ログイン中のユーザーIDを取得
        $userId = $request->user()->id;
        // 家族メンバーをログイン中のユーザーに紐付ける
        $validated['user_id'] = $userId;
        // DB保存
        FamilyMember::create($validated);

        // リダイレクト
        return redirect()->route('onboarding.index', ['step' => 2]);
    }

    // オンボーディングが完了したらusersテーブルに完了日時を保存
    public function completed(Request $request)
    {
        // ログイン中のユーザーを取得
        $user = $request->user();
        // ユーザーが家族メンバーを持っているか確認
        $hasFamilyMember = FamilyMember::where('user_id', $user->id)->exists();
        if ($hasFamilyMember === false) {
            return redirect()->route('onboarding.index', ['step' => 3])
                ->withErrors([
                    'family_member' => '家族メンバーを1人以上登録してください。',
                ]);
        }
        // 保存処理
        $user->onboarding_completed_at = now();
        $user->save();

        return redirect()->route('onboarding-complete');
    }
    // 家族メンバーの編集画面にアクセスされたら編集form画面で、そのメンバーの情報を表示させておく
    // 家族メンバーの編集が終わったらDBデータを更新する
}
