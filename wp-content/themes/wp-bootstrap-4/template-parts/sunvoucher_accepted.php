<?php 
$voucher = get_field ('store_accept_sunvoucher');
if (count($voucher) > 0 && $voucher[0]['value'] == "yes"): 
?>
<div class="container">
	<div class="position-relative">
		<div class="position-absolute w-store-voucher xy-store-voucher">
			<img src="<?php echo get_template_directory_uri (); ?>/assets/images/leaf_voucher.svg">
		</div>
	</div>
</div>
<?php endif; ?>
