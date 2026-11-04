<!--- slides preview --->
<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Slider</div>
			<span class="acf-preview__slug">acf/slides</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@if (!empty($g_slides['title']))
		<p class="text-h6">{{ wp_strip_all_tags($g_slides['title']) }}</p>
		@endif
		@if (!empty($g_slides['header']))
		<p class="text-h5">{{ $g_slides['header'] }}</p>
		@endif
		@if (!empty($g_slides['txt']))
		<p>{!! wp_trim_words(wp_strip_all_tags($g_slides['txt']), 24) !!}</p>
		@endif
		@if (!empty($g_slides['r_slides']))
		<div class="acf-preview__grid">
			@foreach (array_slice((array) $g_slides['r_slides'], 0, 3) as $item)
			<div class="acf-preview__card">
				@if (!empty($item['title']))
				<p class="text-h5">{{ $item['title'] }}</p>
				@endif
				@if (!empty($item['txt']))
				<p>{!! wp_trim_words(wp_strip_all_tags($item['txt']), 24) !!}</p>
				@endif
				@if (!empty($item['button']['title']))
				<div class="acf-preview-actions"><span class="acf-preview-button">{{ $item['button']['title'] }}</span></div>
				@endif
			</div>
			@endforeach
		</div>
		@endif
		@if (!empty($g_slides['button']['title']))
		<div class="acf-preview-actions"><span class="acf-preview-button">{{ $g_slides['button']['title'] }}</span></div>
		@endif
	</div>
</div>
