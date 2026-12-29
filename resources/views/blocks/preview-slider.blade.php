<!--- slider preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Kafelki produktów</div>
			<span class="acf-preview__slug">acf/slider</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@if (!empty($slider_title))
		<p class="text-h5">{{ $slider_title }}</p>
		@endif
		<div class="acf-preview__grid grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5">
			@foreach (array_slice((array) ($slides ?? []), 0, 5) as $item)
			<div class="acf-preview__card flex flex-col gap-2">
				@if (!empty($item['image']['ID']))
				<figure class="acf-preview__media m-0">{!! wp_get_attachment_image($item['image']['ID'], 'thumbnail', false, ['class' => 'h-16 w-16 object-contain']) !!}</figure>
				@endif
				@if (!empty($item['header']))
				<p class="text-h6">{{ $item['header'] }}</p>
				@endif
			</div>
			@endforeach
		</div>
		@if (count((array) ($slides ?? [])) > 5)
		<p>+ {{ count((array) ($slides ?? [])) - 5 }} kolejnych kafelków</p>
		@endif
	</div>
</div>
