<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller as BaseController;
use App\Http\Controllers\Admin\Concerns\NotifiesSubmissionFollowUp;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

abstract class Controller extends BaseController
{
    use NotifiesSubmissionFollowUp;
    /**
     * @return array<string, string>
     */
    protected function siteOptions(): array
    {
        return collect(config('sites.sites', []))
            ->mapWithKeys(fn (array $site, string $key) => [$key => $site['name'] ?? $key])
            ->all();
    }

    /**
     * @param  array<int, string>  $searchColumns
     */
    protected function applyListFilters(Builder $query, Request $request, array $searchColumns = ['title']): Builder
    {
        if ($request->filled('site_key')) {
            $query->where('site_key', $request->string('site_key')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function (Builder $builder) use ($searchColumns, $search): void {
                foreach ($searchColumns as $column) {
                    $builder->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        return $query;
    }
}
