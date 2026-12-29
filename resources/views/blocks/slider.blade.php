<!--- slider --->

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-slider relative -smt' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<div class="__wrapper c-main">
		@if (!empty($slider_title))
		<h2 data-gsap-element="header" class="text-h3">{{ $slider_title }}</h2>
		@endif

		@if (!empty($slides))
		<div class="__cards grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 mt-12">
			@foreach ($slides as $slide)
			<div data-gsap-element="stagger" class="__card flex flex-col bg-white radius p-4">
				@if (!empty($slide['image']['ID']))
				<figure class="__img m-img flex h-24 items-center justify-center">
					{!! wp_get_attachment_image($slide['image']['ID'], 'medium', false, ['class' => 'h-full w-full object-contain']) !!}
				</figure>
				@endif
				@if (!empty($slide['header']))
				<p class="__header text-h7 m-header !text-body">{{ $slide['header'] }}</p>
				@endif
				@if (!empty($slide['text']))
				<div class="__txt !text-body">{!! $slide['text'] !!}</div>
				@endif
			</div>
			@endforeach
		</div>
		@endif
	</div>
</section>
