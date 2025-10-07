<?php
session_start([
  'cookie_httponly' => true,
  'use_strict_mode' => true,
  'cookie_secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

require_once __DIR__ . '/Database/config.php';
require_once __DIR__ . '/Database/functions.php';

$pageTitle = "Donate / Top-Up - Atomic FlyFF";
$pageDescription = "Support Atomic FlyFF and receive Donate Points automatically.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?= htmlspecialchars($pageTitle) ?></title>

<?php include __DIR__ . '/Includes/meta.php'; ?>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="/Assets/css/style.css">

<style>
body {
    background: #0A0F1C;
    color: #ddd;
    font-family: 'Poppins', sans-serif;
}
.active-step { border-color: #00fff2; color: #00fff2; box-shadow: 0 0 8px #00fff2; }
.hidden-step { display: none; }
.step { opacity: 0; transform: translateY(10px); transition: opacity 0.3s ease, transform 0.3s ease; }
.step:not(.hidden-step) { opacity: 1; transform: translateY(0); }
</style>
</head>
<body class="min-h-screen flex flex-col">
<?php include __DIR__ . '/Includes/navbar.php'; ?>
<?php @include __DIR__ . "/Modals/register_modal.php"; ?>
<?php @include __DIR__ . "/Modals/login_modal.php"; ?>

<main class="flex-grow flex flex-col items-center justify-center px-4 py-24">
<div class="max-w-lg w-full bg-black/60 rounded-2xl p-6 shadow-xl border border-cyan-500/20">
<a href="index.php" class="text-gray-400 text-sm hover:text-cyan-400 transition mb-3 block text-center">← Back to Home</a>
<h1 class="text-2xl font-bold text-center text-cyan-400 mb-6">💎 Donate / Top-Up</h1>

<!-- Step Indicators -->
<div class="flex justify-between text-sm mb-6">
  <div id="step1Indicator" class="flex-1 text-center py-2 border-b-2 active-step">1. Payment Method</div>
  <div id="step2Indicator" class="flex-1 text-center py-2 border-b-2 border-gray-600">2. Sender Details</div>
  <div id="step3Indicator" class="flex-1 text-center py-2 border-b-2 border-gray-600">3. Summary</div>
  <div id="step4Indicator" class="flex-1 text-center py-2 border-b-2 border-gray-600">4. Done</div>
</div>

<!-- STEP 1: Payment Method -->
<div id="step1" class="step space-y-4">
<label class="block mb-2 text-gray-300 font-semibold">Select Payment Method</label>
<select id="paymentMethod" class="w-full bg-black/50 border border-gray-700 rounded-lg p-3 text-gray-200 focus:ring-2 focus:ring-cyan-400">
  <option value="">-- Select Payment Method --</option>
  <option value="gcash">GCash</option>
  <option value="maya">Maya</option>
  <option value="wise">Wise Transfer (International)</option>
</select>

<div id="amountContainer">
  <label class="block mt-4 mb-2 text-gray-300 font-semibold">Choose Amount</label>
  <select id="amount" class="w-full bg-black/50 border border-gray-700 rounded-lg p-3 text-gray-200 focus:ring-2 focus:ring-cyan-400">
    <option value="">-- Select Amount --</option>
    <option value="100">₱100 = 200 DP</option>
    <option value="200">₱200 = 400 DP</option>
    <option value="500">₱500 = 1,000 DP</option>
    <option value="1000">₱1,000 = 2,000 DP</option>
  </select>
</div>

<div id="amountWiseContainer" class="hidden-step">
  <label class="block mt-4 mb-2 text-gray-300 font-semibold">Choose Amount (USD)</label>
  <select id="amountWise" class="w-full bg-black/50 border border-gray-700 rounded-lg p-3 text-gray-200 focus:ring-2 focus:ring-cyan-400">
    <option value="">-- Select Amount --</option>
    <option value="5">$5 = 200 DP</option>
    <option value="10">$10 = 400 DP</option>
    <option value="20">$20 = 800 DP</option>
    <option value="50">$50 = 2,000 DP</option>
  </select>
</div>

<label class="block mt-4 mb-2 text-gray-300 font-semibold">Referral Code (Optional)</label>
<input type="text" id="referralCode" placeholder="Enter referral code for +10% DP" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">

<div id="paymentDetails" class="text-center mt-4 mb-4"></div>
<div id="totalDP" class="text-gray-200 font-semibold">Total DP including referral bonus: N/A</div>

<button onclick="goToStep2()" class="w-full mt-6 bg-cyan-500 hover:bg-cyan-600 text-black font-semibold py-2 rounded-lg transition">Next</button>
</div>

<!-- STEP 2: Sender Details -->
<div id="step2" class="step hidden-step space-y-4">
<div id="senderNormal">
  <label class="block mb-1 text-gray-300 font-semibold">Sender Name</label>
  <input type="text" id="senderName" placeholder="Enter your name" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">
  <label class="block mb-1 text-gray-300 font-semibold">Phone Number</label>
  <input type="text" id="senderPhone" placeholder="Enter your phone number" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">
  <label class="block mb-1 text-gray-300 font-semibold">Reference Number (Last 4-6 digits)</label>
  <input type="text" id="senderRef" placeholder="e.g. 123456" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">
</div>

<div id="senderWise" class="hidden-step">
  <label class="block mb-1 text-gray-300 font-semibold">Wise Account Name</label>
  <input type="text" id="wiseName" placeholder="Enter your Wise account name" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">
  <label class="block mb-1 text-gray-300 font-semibold">Transaction Number</label>
  <input type="text" id="wiseTrans" placeholder="Enter transaction number" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">
</div>

<button onclick="goToStep3()" class="w-full bg-cyan-500 hover:bg-cyan-600 text-black font-semibold py-2 rounded-lg transition">Next</button>
<button onclick="goBackToStep1()" class="w-full mt-3 bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 rounded-lg transition">Back</button>
</div>

<!-- STEP 3: Summary -->
<div id="step3" class="step hidden-step space-y-4">
<label class="block mb-1">USERNAME TO RECEIVE POINTS</label>
<input type="text" value="AtomicUser123" readonly class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">

<label class="block mb-1">AMOUNT DONATED</label>
<input type="text" id="confirmAmount" readonly class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">

<label class="block mb-1">DONATE POINTS</label>
<input type="text" id="confirmDP" readonly class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">

<label class="block mb-1">REFERRAL CODE</label>
<input type="text" id="confirmReferral" readonly class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">

<label class="block mb-1">TOTAL DONATE POINTS INC. REFERRAL BONUS</label>
<input type="text" id="confirmTotalDP" readonly class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">

<div id="confirmSenderNormal">
  <label class="block mb-1">Sender Name</label>
  <input type="text" id="confirmSenderName" readonly class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">
  <label class="block mb-1">Phone Number</label>
  <input type="text" id="confirmSenderPhone" readonly class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">
  <label class="block mb-1">Reference Number</label>
  <input type="text" id="confirmSenderRef" readonly class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">
</div>

<div id="confirmSenderWise" class="hidden-step">
  <label class="block mb-1">Wise Account Name</label>
  <input type="text" id="confirmWiseName" readonly class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">
  <label class="block mb-1">Transaction Number</label>
  <input type="text" id="confirmWiseTrans" readonly class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-300">
</div>

<div class="text-gray-400 text-xs">🕒 Date/Time: <span id="dateTime"></span></div>

<button onclick="goToStep4()" class="w-full bg-cyan-500 hover:bg-cyan-600 text-black font-semibold py-2 rounded-lg transition">Confirm</button>
<button onclick="goBackToStep2()" class="w-full mt-3 bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 rounded-lg transition">Back</button>
</div>

<!-- STEP 4: Done -->
<div id="step4" class="step hidden-step text-center">
<h2 class="text-cyan-400 font-bold text-xl mb-4">✅ Donation Submitted!</h2>
<p class="text-gray-300 mb-4">Contact any admin via Discord to send the receipt for faster verification.</p>
<div class="flex flex-col space-y-3">
  <a href="index.php" class="bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 rounded-lg transition">Go to Home</a>
  <a href="https://discord.gg/yourserver" target="_blank" class="bg-cyan-500 hover:bg-cyan-600 text-black font-semibold py-2 rounded-lg transition">Go to Discord</a>
</div>
</div>
</div>
</main>

<?php include __DIR__ . '/Includes/footer.php'; ?>

<script>
let selectedMethod = '';
let selectedAmount = 0;

const step1 = document.getElementById('step1');
const step2 = document.getElementById('step2');
const step3 = document.getElementById('step3');
const step4 = document.getElementById('step4');

const step1Indicator = document.getElementById('step1Indicator');
const step2Indicator = document.getElementById('step2Indicator');
const step3Indicator = document.getElementById('step3Indicator');
const step4Indicator = document.getElementById('step4Indicator');

const totalDPEl = document.getElementById('totalDP');
const paymentDetails = document.getElementById('paymentDetails');

const senderNormal = document.getElementById('senderNormal');
const senderWise = document.getElementById('senderWise');

const confirmSenderNormal = document.getElementById('confirmSenderNormal');
const confirmSenderWise = document.getElementById('confirmSenderWise');

const amountContainer = document.getElementById('amountContainer');
const amountWiseContainer = document.getElementById('amountWiseContainer');

function updatePaymentDetails() {
    let info = '';
    if(selectedMethod === 'gcash'){
        info = `<h3 class="text-cyan-400 font-semibold mb-2">GCash Information</h3>
                <p>Send to: <b>0917 123 4567</b><br>Email: <b>atomicflyff@gcash.com</b></p>`;
    } else if(selectedMethod === 'maya'){
        info = `<h3 class="text-cyan-400 font-semibold mb-2">Maya Information</h3>
                <p>Send to: <b>0918 987 6543</b><br>Email: <b>atomicflyff@maya.com</b></p>`;
    } else if(selectedMethod === 'wise'){
        info = `<h3 class="text-cyan-400 font-semibold mb-2">Wise Transfer</h3>
                <p>Send to: <b>atomicflyff@wise.com</b><br>Currency: USD</p>`;
    }
    paymentDetails.innerHTML = info;
}

function updateTotalDP() {
    let dp = 0;
    if(selectedMethod === 'gcash' || selectedMethod === 'maya'){
        selectedAmount = Number(document.getElementById('amount').value);
        if(!selectedAmount){ totalDPEl.innerText = 'Total DP including referral bonus: N/A'; return; }
        dp = selectedAmount * 2;
    } else if(selectedMethod === 'wise'){
        selectedAmount = Number(document.getElementById('amountWise').value);
        if(!selectedAmount){ totalDPEl.innerText = 'Total DP including referral bonus: N/A'; return; }
        dp = selectedAmount * 40; // $1 = 40DP
    }

    const referral = document.getElementById('referralCode').value;
    const bonus = referral ? dp * 0.1 : 0;
    totalDPEl.innerText = 'Total DP including referral bonus: ' + (dp + bonus) + ' DP';
}

function goToStep2(){
    selectedMethod = document.getElementById('paymentMethod').value;
    if(!selectedMethod){ alert('Please select a payment method.'); return; }

    // show/hide amount container
    if(selectedMethod === 'wise'){
        senderNormal.classList.add('hidden-step');
        senderWise.classList.remove('hidden-step');
        amountContainer.classList.add('hidden-step');
        amountWiseContainer.classList.remove('hidden-step');
    } else {
        senderNormal.classList.remove('hidden-step');
        senderWise.classList.add('hidden-step');
        amountContainer.classList.remove('hidden-step');
        amountWiseContainer.classList.add('hidden-step');
    }

    updateTotalDP();
    updatePaymentDetails();

    // check amount
    if((selectedMethod === 'gcash' || selectedMethod === 'maya') && !Number(document.getElementById('amount').value)){
        alert('Please select an amount.'); return;
    }
    if(selectedMethod === 'wise' && !Number(document.getElementById('amountWise').value)){
        alert('Please select an amount.'); return;
    }

    step1.classList.add('hidden-step');
    step2.classList.remove('hidden-step');
    step1Indicator.classList.remove('active-step');
    step2Indicator.classList.add('active-step');
}

function goToStep3(){
    // check amount again
    if((selectedMethod === 'gcash' || selectedMethod === 'maya') && !Number(document.getElementById('amount').value)){
        alert('Please select an amount.'); return;
    }
    if(selectedMethod === 'wise' && !Number(document.getElementById('amountWise').value)){
        alert('Please select an amount.'); return;
    }

    let dp = 0;
    if(selectedMethod === 'gcash' || selectedMethod === 'maya'){
        selectedAmount = Number(document.getElementById('amount').value);
        dp = selectedAmount * 2;
    } else if(selectedMethod === 'wise'){
        selectedAmount = Number(document.getElementById('amountWise').value);
        dp = selectedAmount * 40;
    }

    const referral = document.getElementById('referralCode').value;
    const bonus = referral ? dp * 0.1 : 0;
    const totalDP = dp + bonus;

    document.getElementById('confirmAmount').value = (selectedMethod === 'wise' ? '$' : '₱') + selectedAmount;
    document.getElementById('confirmDP').value = dp + ' DP';
    document.getElementById('confirmReferral').value = referral || 'N/A';
    document.getElementById('confirmTotalDP').value = totalDP + ' DP';

    if(selectedMethod === 'wise'){
        confirmSenderWise.classList.remove('hidden-step');
        confirmSenderNormal.classList.add('hidden-step');
        document.getElementById('confirmWiseName').value = document.getElementById('wiseName').value;
        document.getElementById('confirmWiseTrans').value = document.getElementById('wiseTrans').value;
    } else {
        confirmSenderNormal.classList.remove('hidden-step');
        confirmSenderWise.classList.add('hidden-step');
        document.getElementById('confirmSenderName').value = document.getElementById('senderName').value;
        document.getElementById('confirmSenderPhone').value = document.getElementById('senderPhone').value;
        document.getElementById('confirmSenderRef').value = document.getElementById('senderRef').value;
    }

    document.getElementById('dateTime').innerText = new Date().toLocaleString();

    step2.classList.add('hidden-step');
    step3.classList.remove('hidden-step');
    step2Indicator.classList.remove('active-step');
    step3Indicator.classList.add('active-step');
}

function goToStep4(){
    step3.classList.add('hidden-step');
    step4.classList.remove('hidden-step');
    step3Indicator.classList.remove('active-step');
    step4Indicator.classList.add('active-step');
}

function goBackToStep1(){
    step2.classList.add('hidden-step');
    step1.classList.remove('hidden-step');
    step2Indicator.classList.remove('active-step');
    step1Indicator.classList.add('active-step');

    // reset step1 indicators
    updatePaymentDetails();
    updateTotalDP();
}

function goBackToStep2(){
    step3.classList.add('hidden-step');
    step2.classList.remove('hidden-step');
    step3Indicator.classList.remove('active-step');
    step2Indicator.classList.add('active-step');
}

document.getElementById('paymentMethod').addEventListener('change', ()=>{
    selectedMethod = document.getElementById('paymentMethod').value;
    if(selectedMethod === 'wise'){
        amountContainer.classList.add('hidden-step');
        amountWiseContainer.classList.remove('hidden-step');
    } else {
        amountContainer.classList.remove('hidden-step');
        amountWiseContainer.classList.add('hidden-step');
    }
    updatePaymentDetails();
    updateTotalDP();
});

document.getElementById('amount').addEventListener('change', updateTotalDP);
document.getElementById('amountWise').addEventListener('change', updateTotalDP);
document.getElementById('referralCode').addEventListener('input', updateTotalDP);
</script>

</body>
</html>
