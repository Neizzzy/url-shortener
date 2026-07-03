<?php

namespace App\Services;

use App\DTOs\LinkDTO;
use App\Models\Link;
use App\Models\LinkStatistic;
use App\Models\User;
use Hashids\HashidsInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

readonly class LinkService
{
    public function __construct(
        private HashidsInterface $hashids
    ) {}

    public function create(LinkDTO $dto, User $user)
    {
        return DB::transaction(function () use ($dto, $user) {
            $link = $user->links()->create([
                'url' => $dto->url
            ]);

            $link->code = $this->hashids->encode($link->id);
            $link->save();

            return $link;
        });
    }

    public function getUserLinks(User $user, string $orderById = 'desc', int $per = 10): LengthAwarePaginator
    {
        return Link::where('user_id', $user->id)
            ->withCount('statistics')
            ->orderBy('id', $orderById)
            ->paginate($per);
    }

    public function delete(Link $link): void
    {
        $link->delete();
    }

    public function getLinkByCode(string $code): ?Link
    {
        return Link::where('code', $code)->first();
    }

    public function captureRedirect(Link $link, string $ip): LinkStatistic
    {
        return $link->statistics()->create([
            'ip' => $ip,
        ]);
    }

    public function getLinkStatistics(Link $link, string $orderById = 'desc', int $per = 15): LengthAwarePaginator
    {
        return LinkStatistic::where('link_id', $link->id)
            ->orderBy('id', $orderById)
            ->paginate($per);
    }

    public function getTotalClicks(User $user): int
    {
        return Link::where('user_id', $user->id)
            ->withCount('statistics')
            ->get()
            ->sum('statistics_count');
    }
}
