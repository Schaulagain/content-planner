<?php

namespace App\Livewire;

use App\Enums\Kind;
use App\Models\Post;
use App\Models\Review;
use App\Support\WeekRange;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('This week')]
class Week extends Component
{
    public string $learning = '';

    public bool $saved = false;

    public function mount(): void
    {
        $this->learning = (string) Review::forWeek(WeekRange::current()->start)?->learning;
    }

    public function save(): void
    {
        $this->validate(['learning' => ['required', 'string', 'max:500']]);

        Review::saveForWeek(WeekRange::current()->start, trim($this->learning));

        $this->saved = true;
    }

    public function render()
    {
        $week = WeekRange::current();

        $posts = Post::query()
            ->with(['idea.series', 'stats'])
            ->whereBetween('posted_at', [$week->start->utc(), $week->end->utc()])
            ->orderBy('posted_at')
            ->get();

        return view('livewire.week', [
            'week' => $week,
            'posts' => $posts,
            'target' => config('planner.posts_per_week'),
            'byKind' => $this->byKind($posts),
            'learnings' => Review::query()
                ->whereDate('week_start', '<', $week->start->toDateString())
                ->latest('week_start')
                ->get(),
        ]);
    }

    /**
     * This week's posts and views for each kind that has any, Nature first and
     * ideas without a kind last. Views count every platform's recorded stats.
     *
     * @param  Collection<int, Post>  $posts
     * @return list<array{label: string, posts: int, views: int}>
     */
    private function byKind(Collection $posts): array
    {
        $groups = [];

        foreach ([...Kind::cases(), null] as $kind) {
            $ofKind = $posts->filter(fn (Post $post) => $post->idea->kind === $kind);

            if ($ofKind->isNotEmpty()) {
                $groups[] = [
                    'label' => $kind?->label() ?? 'No kind',
                    'posts' => $ofKind->count(),
                    'views' => (int) $ofKind->sum(fn (Post $post) => $post->stats->sum('views')),
                ];
            }
        }

        return $groups;
    }
}
