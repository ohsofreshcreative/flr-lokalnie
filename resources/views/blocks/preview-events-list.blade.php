<!--- events-list preview --->
<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Lista Wydarzeń</div>
			<span class="acf-preview__slug">acf/events-list</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@if (!empty($events['subheader']))
		<p class="text-h6">{{ wp_strip_all_tags($events['subheader']) }}</p>
		@endif
		@if (!empty($events['header']))
		<p class="text-h5">{{ $events['header'] }}</p>
		@endif
		<p>Lista wydarzeń z wybranej kategorii produktów, z opcjonalną sekcją newslettera.</p>
	</div>
</div>
