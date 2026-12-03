@forelse($jobs as $job)
  @include('partials.job-card')
@empty
  @include('partials.empty', ['title' => 'No jobs match your filters', 'text' => 'Try removing a filter or searching a different skill.'])
@endforelse
@if(method_exists($jobs, 'links'))<div>{{ $jobs->links() }}</div>@endif
