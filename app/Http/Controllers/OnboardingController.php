<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFamilyMemberRequest;
use App\Http\Requests\UpdateFamilyMemberRequest;
use App\Models\FamilyMember;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    // オンボーディングの画面表示
    public function index(Request $request): View
    {
        // ログインユーザーに紐づく家族メンバーを取得
        $members = $request->user()->familyMembers()->get();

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
    public function edit(Request $request, $id)
    {
        $member = $request->user()->familyMembers()->findOrFail($id);

        return view('onboarding.member-edit', compact('member'));
    }

    // 家族メンバーの編集が終わったらDBデータを更新する
    public function update(UpdateFamilyMemberRequest $request, $id)
    {
        // 更新対象の取得・所有者確認
        $member = $request->user()->familyMembers()->findOrFail($id);
        // バリデーション済みの値を取得
        $validated = $request->validated();
        // DBのデータを更新
        $member->update($validated);

        return redirect()->route('onboarding.index', ['step' => 2]);
    }

    // 家族メンバーの削除をする
    public function destroy(Request $request, $id)
    {
        // 削除対象者の取得・所有者確認
        $member = $request->user()->familyMembers()->findOrFail($id);
        // 対象のメンバー削除
        $member->delete();

        return redirect()->route('onboarding.index', ['step' => 2]);
    }
}
