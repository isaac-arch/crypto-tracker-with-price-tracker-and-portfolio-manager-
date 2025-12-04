<?php
// dashboard.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
include 'config.php';
$user_name = htmlspecialchars($_SESSION['name']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard - CryptoTrackr</title>
    <style>
        body{font-family:Arial, sans-serif; background:#f5f7fb; margin:0; padding:20px}
        .top{display:flex;align-items:center;gap:12px;justify-content:space-between;max-width:1200px;margin:0 auto 14px;}
        .card{background:#fff;padding:16px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.04)}
        .left{width:48%; float:left}
        .right{width:50%; float:right}
        input, select{width:100%;padding:10px;margin:8px 0;border:1px solid #ddd;border-radius:6px;box-sizing:border-box}
        .btn{background:#0b6efd;color:#fff;padding:10px;border:none;border-radius:6px;cursor:pointer}
        table{width:100%;border-collapse:collapse;margin-top:12px}
        th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}
        .muted{color:#666;font-size:13px}
        .green{color:#16a34a}
        .red{color:#dc2626}
        .clearfix::after{content:'';display:block;clear:both}
        .controls{display:flex;gap:8px}
        .small{padding:6px 8px;border-radius:6px;border:none;cursor:pointer}
    </style>
</head>
<body>
<div style="max-width:1200px;margin:auto;">
    <div class="top">
        <div>
            <h2 style="margin:0">CryptoTrackr</h2>
            <div class="muted">Welcome, <?php echo $user_name; ?></div>
        </div>
        <div class="controls">
            <button class="small" onclick="fetchPrices()">Refresh Prices</button>
            <a href="logout.php" style="text-decoration:none"><button class="small">Logout</button></a>
        </div>
    </div>

    <div class="clearfix">
        <div class="left card">
            <h3 style="margin-top:0">Add Crypto Holding</h3>
            <form id="assetForm" onsubmit="addAsset(event)">
                <label>Coin</label>
                <select id="coin" required>
                    <!-- coin options use coingecko ids -->
                    <option value="bitcoin" data-symbol="BTC">Bitcoin (BTC)</option>
                    <option value="ethereum" data-symbol="ETH">Ethereum (ETH)</option>
                    <option value="binancecoin" data-symbol="BNB">BNB (BNB)</option>
                    <option value="solana" data-symbol="SOL">Solana (SOL)</option>
                    <option value="litecoin" data-symbol="LTC">Litecoin (LTC)</option>
                    <option value="polygon" data-symbol="MATIC">Polygon (MATIC)</option>
                    <option value="ripple" data-symbol="XRP">XRP (XRP)</option>
                </select>

                <label>Amount (how many coins you hold)</label>
                <input type="number" step="0.00000001" id="amount" placeholder="e.g. 0.25" required>

                <label>Buy Price (USD) — optional</label>
                <input type="number" step="0.00000001" id="buy_price" placeholder="e.g. 45000">

                <button class="btn" type="submit">Add to Portfolio</button>
            </form>

            <div id="msg" style="margin-top:10px"></div>
        </div>

        <div class="right card">
            <h3 style="margin-top:0">Portfolio Summary</h3>
            <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
                <div style="flex:1">
                    <div class="muted">Total Value (USD)</div>
                    <div id="totalValue" style="font-size:20px;font-weight:700">$0.00</div>
                </div>
                <div style="flex:1">
                    <div class="muted">Total Profit/Loss</div>
                    <div id="totalPL" style="font-size:18px;font-weight:700">$0.00</div>
                </div>
            </div>

            <div id="portfolioTableWrap">
                <table id="portfolioTable">
                    <thead>
                        <tr><th>Coin</th><th>Amount</th><th>Price (USD)</th><th>Value (USD)</th><th>P/L</th><th>Action</th></tr>
                    </thead>
                    <tbody id="portfolioBody">
                        <tr><td colspan="6" class="muted">Loading portfolio...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div style="height:20px"></div>
    <div class="card">
        <h3 style="margin-top:0">Notes</h3>
        <p class="muted">Prices are retrieved from CoinGecko. Add your holdings to see live portfolio value and profit or loss based on the current market price. For production usage, add input validation, rate limiting and secure the endpoints.</p>
    </div>
</div>

<script>
/* Inline JS: fetch portfolio and live prices, compute totals, add/delete assets */

/* helper: fetch JSON from PHP endpoint */
async function api(endpoint, data = null) {
    const opts = data ? { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(data) } : {};
    const res = await fetch(endpoint, opts);
    return res.json();
}

/* get portfolio and render */
async function loadPortfolio() {
    const res = await api('get_portfolio.php');
    if (!res || !res.success) {
        document.getElementById('portfolioBody').innerHTML = '<tr><td colspan="6" class="muted">Could not load portfolio</td></tr>';
        return;
    }
    const portfolio = res.data;
    if (portfolio.length === 0) {
        document.getElementById('portfolioBody').innerHTML = '<tr><td colspan="6" class="muted">You have no assets — add one.</td></tr>';
        document.getElementById('totalValue').innerText = '$0.00';
        document.getElementById('totalPL').innerText = '$0.00';
        return;
    }

    // collect unique coin ids
    const ids = [...new Set(portfolio.map(p => p.coin_id))].join(',');
    // fetch prices from CoinGecko
    try {
        // CoinGecko simple price endpoint, vs_currency=usd
        const url = 'https://api.coingecko.com/api/v3/simple/price?ids=' + encodeURIComponent(ids) + '&vs_currencies=usd';
        const priceRes = await fetch(url);
        const prices = await priceRes.json();

        // render rows
        let rows = '';
        let totalValue = 0;
        let totalPL = 0;

        for (const p of portfolio) {
            const coin_id = p.coin_id;
            const symbol = p.coin_symbol.toUpperCase();
            const amount = parseFloat(p.amount);
            const current_price = (prices[coin_id] && prices[coin_id].usd) ? parseFloat(prices[coin_id].usd) : 0;
            const value = current_price * amount;
            totalValue += value;

            let plText = 'N/A', plVal = 0;
            if (p.buy_price_usd && parseFloat(p.buy_price_usd) > 0) {
                plVal = (current_price - parseFloat(p.buy_price_usd)) * amount;
                totalPL += plVal;
                plText = (plVal >= 0 ? '<span class="green">+$' + numberWithCommas(plVal.toFixed(2)) + '</span>' : '<span class="red">-$' + numberWithCommas(Math.abs(plVal).toFixed(2)) + '</span>');
            } else {
                plText = '<span class="muted">No buy price</span>';
            }

            rows += '<tr>' +
                '<td>' + escapeHtml(p.coin_id) + ' <small>(' + symbol + ')</small></td>' +
                '<td>' + numberWithCommas(amount) + '</td>' +
                '<td>$' + numberWithCommas(current_price.toFixed(2)) + '</td>' +
                '<td>$' + numberWithCommas(value.toFixed(2)) + '</td>' +
                '<td>' + plText + '</td>' +
                '<td><button class="small" onclick="deleteAsset(' + p.id + ')">Delete</button></td>' +
                '</tr>';
        }

        document.getElementById('portfolioBody').innerHTML = rows;
        document.getElementById('totalValue').innerText = '$' + numberWithCommas(totalValue.toFixed(2));
        const plEl = document.getElementById('totalPL');
        plEl.innerText = (totalPL >= 0 ? '+$' : '-$') + numberWithCommas(Math.abs(totalPL).toFixed(2));
        plEl.className = totalPL >=0 ? 'green' : 'red';
    } catch (err) {
        document.getElementById('portfolioBody').innerHTML = '<tr><td colspan="6" class="muted">Error fetching prices</td></tr>';
    }
}

/* add asset (calls add_asset.php) */
async function addAsset(e) {
    e.preventDefault();
    const coin = document.getElementById('coin');
    const coin_id = coin.value;
    const coin_symbol = coin.options[coin.selectedIndex].getAttribute('data-symbol') || coin_id;
    const amount = document.getElementById('amount').value;
    const buy_price = document.getElementById('buy_price').value;

    const payload = { coin_id, coin_symbol, amount, buy_price };
    const res = await api('add_asset.php', payload);
    const msg = document.getElementById('msg');
    if (res && res.success) {
        msg.innerHTML = '<div style="color:#065f46">Added successfully</div>';
        document.getElementById('assetForm').reset();
        loadPortfolio();
    } else {
        msg.innerHTML = '<div style="color:#b91c1c">' + (res.error || 'Add failed') + '</div>';
    }
}

/* delete asset */
async function deleteAsset(id) {
    if (!confirm('Delete this asset?')) return;
    const res = await api('delete_asset.php', { id });
    if (res && res.success) {
        loadPortfolio();
    } else {
        alert(res.error || 'Delete failed');
    }
}

/* refresh prices manually (calls loadPortfolio) */
function fetchPrices() { loadPortfolio(); }

/* helpers */
function numberWithCommas(x) { return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); }
function escapeHtml(text) { return String(text).replace(/[&<>"']/g, function(m){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]; }); }

window.onload = function(){ loadPortfolio(); };
</script>
</body>
</html>