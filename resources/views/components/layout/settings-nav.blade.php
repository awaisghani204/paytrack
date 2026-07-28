<div class="flex gap-1 border-b border-gray-200 mb-6">
  @foreach([
      ['route' => 'settings.company', 'label' => 'Company Profile'],
      ['route' => 'settings.departments', 'label' => 'Departments'],
      ['route' => 'settings.designations', 'label' => 'Designations'],
      ['route' => 'settings.shifts', 'label' => 'Shifts'],
      ['route' => 'settings.salary-components', 'label' => 'Salary Components'],
  ] as $tab)
    <a href="{{ route($tab['route']) }}" wire:navigate
      class="px-4 py-2.5 text-sm font-medium border-b-2 -mb-px transition-colors
        {{ request()->routeIs($tab['route']) 
           ? 'border-navy text-navy' 
           : 'border-transparent text-gray-500 hover:text-gray-700' }}">
      {{ $tab['label'] }}
    </a>
  @endforeach
</div>
