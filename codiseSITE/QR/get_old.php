<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
		//var variaveis=location.search.split("?");
		//var param = variaveis[1].split("=");
		var param = <?=$_GET["p"]?>;
  window.location.href = "http://psdi.codise.gov-se/patrimonio/bem/get/" + param;
</script>