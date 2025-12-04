// Fetch live prices using CoinGecko API
async function loadPrices() {
    try {
        let url = "https://api.coingecko.com/api/v3/simple/price?ids=bitcoin,ethereum,bnb,solana&vs_currencies=usd";
        let response = await fetch(url);
        let data = await response.json();

        document.getElementById("btc-price").innerText = "$" + data.bitcoin.usd.toLocaleString();
        document.getElementById("eth-price").innerText = "$" + data.ethereum.usd.toLocaleString();
        document.getElementById("bnb-price").innerText = "$" + data.bnb.usd.toLocaleString();
        document.getElementById("sol-price").innerText = "$" + data.solana.usd.toLocaleString();

    } catch (error) {
        console.log("Unable to load prices", error);
    }
}

// Calculate profit/loss
function calculateProfit() {
    let coinName = document.getElementById("coin").value;
    let buyPrice = parseFloat(document.getElementById("buy_price").value);
    let amount = parseFloat(document.getElementById("amount").value);

    if (!coinName || !buyPrice || !amount) {
        alert("Please fill all fields");
        return;
    }

    let currentPrice = parseFloat(document.getElementById(coinName + "-price").innerText.replace("$","").replace(",",""));
    let totalBuy = buyPrice * amount;
    let totalNow = currentPrice * amount;

    let profit = totalNow - totalBuy;

    let result = document.getElementById("result");

    result.innerHTML = `
        <h3>Profit/Loss Result:</h3>
        <p>Total Investment: $${totalBuy.toLocaleString()}</p>
        <p>Current Value: $${totalNow.toLocaleString()}</p>
        <p class="${profit >= 0 ? 'gain' : 'loss'}">
            Profit/Loss: $${profit.toLocaleString()}
        </p>
    `;
}

// Auto-load prices on page start
window.onload = loadPrices;