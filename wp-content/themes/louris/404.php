<?php 
	get_header(); 
	$louris_settings = louris_global_settings();
?>
<div class="page-404">
	<div class="content-page-404">
		<div class="title-error">
			<?php if(isset($louris_settings["title-error"]) && $louris_settings["title-error"]){
				echo esc_html($louris_settings["title-error"]);
			}else{
				echo esc_html__("404", "louris");
			}?>
		</div>
		<div class="sub-title">
			<?php if(isset($louris_settings["sub-title"]) && $louris_settings["sub-title"]){
				echo esc_html($louris_settings["sub-title"]);
			}else{
				echo esc_html__("Oops! That page can't be found.", "louris");
			}?>
		</div>
		<div class="sub-error">
			<?php if(isset($louris_settings["sub-error"]) && $louris_settings["sub-error"]){
				echo esc_html($louris_settings["sub-error"]);
			}else{
				echo esc_html__("We're really sorry but we can't seem to find the page you were looking for.", "louris");
			}?>
		</div>
		<a class="btn" href="<?php echo esc_url( home_url('/') ); ?>">
			<?php if(isset($louris_settings["btn-error"]) && $louris_settings["btn-error"]){
				echo esc_html($louris_settings["btn-error"]);}
			else{
				echo esc_html__("Back The Homepage", "louris");
			}?>
		</a>
	</div>
</div>
<?php
get_footer();