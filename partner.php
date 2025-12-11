<?php
    require_once('language.php');
?>
<style>
    /* Logo Slider */

.logo-slider {
	background: #161129;
	-webkit-box-shadow: 0 0px 0px 0px rgba(0, 0, 0, 0.125);
	box-shadow: 0 0px 0px 0px rgba(0, 0, 0, 0.125);
	margin: auto;
	overflow: hidden;
	position: relative;
	width: 100%;
	border-radius: 15px;
    margin-top: 0px;
}

.logo-slider::before, .logo-slider::after {

	content: "";
	height: 60px;
	position: absolute;
	width: 200px;
	z-index: 2;
}

.logo-slider::after {
	right: 0;
	top: 0;
	-webkit-transform: rotateZ(180deg);
	transform: rotateZ(180deg);
	
}

.logo-slider::before {
	left: 0;
	top: 0;
}

.logo-slider .logo-slide-track {
	-webkit-animation: logo-scroll 60s linear infinite;
	animation: logo-scroll 60s linear infinite;
	display: -webkit-box;
	display: -ms-flexbox;
	display: flex;
	width: calc(250px * 14);
  animation-duration: 30s;
  animation-iteration-count: infinite;
}

.logo-slider .slide {
	height: 60px;
	width: 150px;
	padding: 20px;
}

@-webkit-keyframes logo-scroll {
	0% {
		-webkit-transform: translateX(0);
		transform: translateX(0);
	}

	100% {
		-webkit-transform: translateX(calc(-250px * 7));
		transform: translateX(calc(-250px * 7));
	}
}

@keyframes logo-scroll {
	0% {
		-webkit-transform: translateX(0);
		transform: translateX(0);
	}

	100% {
		-webkit-transform: translateX(calc(-250px * 7));
		transform: translateX(calc(-250px * 7));
	}
}

</style>
<br>
<div class="section-title" style="
    color: white;
"><?php echo translate('Partners'); ?></div>
<div class="logo-slider">
	<div class="logo-slide-track">
		<div class="slide">
    			<img src="/assets/img/binance1.png" alt="" />
		</div>
		<div class="slide">
			<img src="https://altcoinsbox.com/wp-content/uploads/2023/01/full-gate.io-logo.png" alt=""width="150px" />
		</div>
		<div class="slide">
			<img src="https://altcoinsbox.com/wp-content/uploads/2023/01/full-kucoin-logo.png" alt="" width="150px"/>
		</div>
		<div class="slide">
			<img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/1a/Coinbase.svg/2560px-Coinbase.svg.png" alt="" width="150px"/>
		</div>
		<div class="slide">
			<img src="https://altcoinsbox.com/wp-content/uploads/2023/01/full-kraken-logo.png" alt="" width="150px"/>
		</div>
		<div class="slide">
			<img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2c/OKX_logo.svg/1024px-OKX_logo.svg.png" alt="" width="150px" />
		</div>
	<div class="slide">
			<img src="https://altcoinsbox.com/wp-content/uploads/2023/01/full-gate.io-logo.png" alt=""width="150px" />
		</div>
		<div class="slide">
			<img src="https://altcoinsbox.com/wp-content/uploads/2023/01/full-kucoin-logo.png" alt="" width="150px"/>
		</div>
		<div class="slide">
			<img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/1a/Coinbase.svg/2560px-Coinbase.svg.png" alt="" width="150px"/>
		</div>
		<div class="slide">
			<img src="https://altcoinsbox.com/wp-content/uploads/2023/01/full-kraken-logo.png" alt=""width="150px" />
		</div>
		<div class="slide">
			<img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2c/OKX_logo.svg/1024px-OKX_logo.svg.png" alt="" width="150px" />
		</div>
			<div class="slide">
				<img src="/assets/img/binance1.png" alt="" width="150px"/>
		</div>
		<div class="slide">
			<img src="https://altcoinsbox.com/wp-content/uploads/2023/01/full-kucoin-logo.png" alt="" width="150px"/>
		</div>
		<div class="slide">
			<img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/1a/Coinbase.svg/2560px-Coinbase.svg.png" alt="" width="150px"/>
		</div>
	</div>
</div>