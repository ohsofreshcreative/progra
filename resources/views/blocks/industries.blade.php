<!--- industries --->

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-industries relative -smt' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<div class="__wrapper relative c-main">
		@if ($gfx && !empty($gfximg['url']))
		<img
			data-gsap-element="header"
			class="__gfx pointer-events-none absolute opacity-40 top-0 -left-30 -translate-y-1/4 z-0"
			src="{{ $gfximg['url'] }}"
			alt=""
			aria-hidden="true">
		@endif

		<div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
			<div>
				@if (!empty($g_industries['label']))
				<p data-gsap-element="header" class="__title">{{ $g_industries['label'] }}</p>
				@endif
				@if (!empty($g_industries['header']))
				<h2 data-gsap-element="header" class="text-h3">{{ $g_industries['header'] }}</h2>
				@endif
			</div>
			@if (!empty($g_industries['button']))
			<div class="inline-buttons">
				<x-button :href="$g_industries['button']['url']" variant="primary" data-gsap-element="btn">
					{{ $g_industries['button']['title'] }}
				</x-button>
			</div>
			@endif
		</div>

		@if (!empty($r_industries))
		<div class="__cards relative z-20 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-12">
			@foreach ($r_industries as $item)
			<div data-gsap-element="stagger" class="__card relative overflow-hidden radius h-[337px]">
				@if (!empty($item['image']['url']))
				<img class="absolute inset-0 w-full h-full object-cover" src="{{ $item['image']['url'] }}" alt="{{ $item['image']['alt'] ?? '' }}">
				@endif
				<div class="absolute inset-0 z-10 bg-linear-to-b from-transparent to-primary-800/90"></div>
				<div class="__content relative z-20 flex flex-col justify-end h-full p-8 text-white">
					@if (!empty($item['title']))
					<p class="text-h6 text-white!">{{ $item['title'] }}</p>
					@endif
					@if (!empty($item['text']))
					<p class="text-white!">{!! nl2br(e($item['text'])) !!}</p>
					@endif
				</div>
			</div>
			@endforeach
		</div>
		@endif
	</div>
</section>