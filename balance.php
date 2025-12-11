

<select id="currency" name="currency" onchange="updateBalance()" style="height: 22px;
    width: 65px;
    max-width: 65px;
    background: rgba(22, 17, 41, 0.13);
    border-radius: 16px;
    box-shadow: 0 4px 30px rgb(0 0 0 / 10%);
    backdrop-filter: blur(4.5px);
    -webkit-backdrop-filter: blur(4.5px);
    border: none;">
    <option value="AZN">AZN</option>
    <option value="USDT">USDT</option>
</select>
 <a href="my-settings" class="headerButton">
                        <span class="btn btn-primary"><div id="result"></span></div>
                    </a>

    <?php
    // Kullanıcının bakiyesi (örnek değer)
    $user_balance = $user_balance;
    $priceusdt = $priceusdt;
    ?>
  <script>
      function updateBalance() {
  var selectedCurrency = document.getElementById("currency").value;
  var userBalance = <?php echo $user_balance; ?>;
  var conversionRate = 1 / 1.70; // Inverse of the conversion rate: 1 AZN = 1 / 1.70 USD
  var convertedBalance = selectedCurrency === "AZN" ? userBalance : userBalance * conversionRate;
  document.getElementById("result").innerHTML = convertedBalance.toFixed(2) + " " + selectedCurrency;
}


        // Sayfa yüklendiğinde bakiyeyi güncelle
        updateBalance();
    </script>