<section class="hidden" data-step data-view="2">
    <h1 class="mt-6 w-full text-center text-2xl font-bold">ご家族のメンバーを登録しましょう</h1>
    <p class="mt-4 w-full text-center text-gray-500">献立の提案や買い物リストの計画に使います。<br>まずは、一人ずつ登録してください。</p>
    <ul>
        @forelse ($members as $member)
            <x-onboarding.family-member-card :member="$member" />
        @empty
            <x-onboarding.error-not-member />
    家族メンバーがいません
</p>

        @endforelse
    </ul>
    <flux:button variant="primary" color="green" class="w-full mb-4 mt-4" type="button"
        href="{{ route('onboarding.member-create') }}">+ 家族メンバー追加</flux:button>
    <x-step-buttons />
</section>
