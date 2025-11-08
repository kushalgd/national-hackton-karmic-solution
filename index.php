<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli("localhost", "root", "", "can1");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $emp_id = $_POST['emp_id'] ?? '';
    $meal_type = $_POST['meal_type'] ?? '';
    $date = date("Y-m-d");

    $sql = "INSERT INTO meal_choices (emp_id, meal_type, date)
            VALUES ('$emp_id', '$meal_type', '$date')";
    $conn->query($sql);

    $notif = "INSERT INTO notifications (message, created_at)
              VALUES ('Employee $emp_id ordered $meal_type', NOW())";
    $conn->query($notif);

    $conn->close();
}
?>




<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Karmic Canteen — Prototype</title>
<style>
  :root{
    --bg:#0f1724; --card:#0b1220; --muted:#9aa6b2; --accent:#6ee7b7;
    --glass: rgba(255,255,255,0.03); --danger:#ff6b6b;
    font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
  }
  *{box-sizing:border-box}
  html,body{height:100%}
  body{margin:0; background: linear-gradient(180deg,#061124 0%, #071827 60%); color:#e6eef6;
    display:flex; align-items:flex-start; justify-content:center; padding:28px;}
  .app{width:100%; max-width:1100px; display:grid; grid-template-columns: 360px 1fr; gap:20px; align-items:start;}
  .sidebar{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
    border:1px solid rgba(255,255,255,0.03); border-radius:14px; padding:20px; box-shadow:0 6px 30px rgba(2,6,23,0.6);
    backdrop-filter: blur(6px); height:calc(100vh - 56px); position:sticky; top:28px; overflow:auto;}
  .btn{background:linear-gradient(90deg,#22c55e,#06b6d4); border:none; color:#021; padding:10px 12px;
    border-radius:10px; font-weight:600; cursor:pointer;}
  .btn:active{transform:translateY(1px)}
  .btn.ghost{background:transparent; border:1px solid rgba(255,255,255,0.08); color:#9aa6b2}
  .card{background:rgba(255,255,255,0.02); border-radius:12px; border:1px solid rgba(255,255,255,0.03); padding:14px;}
  .toast{position:fixed; right:28px; bottom:28px; padding:12px 14px; border-radius:12px;
    background:#081425; border:1px solid rgba(255,255,255,0.03); box-shadow:0 12px 30px rgba(3,6,10,0.6);
    display:none; gap:12px; align-items:center; z-index:9999;}
  .input{width:100%; padding:10px; margin:6px 0; border-radius:6px; border:none; background:#1a2437; color:#fff;}
  .muted{color:#9aa6b2;}
</style>
</head>
<body>
   

<div class="app">
  <aside class="sidebar card">
    <h1>Karmic Canteen</h1>
    <p class="muted">Employee meal tracking — Prototype</p>

    <!-- ✅ Step 1: Employee ID + OTP -->
    <div id="otpArea" class="login">
      <input id="empId" class="input" placeholder="Enter Employee ID" />
      <input id="otp" class="input" placeholder="Enter One-Time Password" type="password" />
      <button class="btn" onclick="verifyOTP()">Verify</button>
      <p class="muted" style="font-size:13px;">Demo: EmpID = 1001, OTP = 1234</p>
    </div>

    <!-- ✅ Step 2: After successful OTP verification -->
    <div id="authArea" class="login" style="display:none;">
      <input id="username" class="input" placeholder="email" value="employee1@example.com" />
      <input id="password" class="input" placeholder="password" type="password" value="password" />
      <button class="btn" onclick="login()">Sign in</button>
      <button class="btn ghost" onclick="loginAsAdmin()">Admin</button>
    </div>

    <div id="userCard" style="display:none">
      <p id="displayName"></p>
      <button class="btn ghost" onclick="logout()">Sign out</button>
    </div>
  </aside>

  <main class="main card">
    <h2 id="pageTitle">Employee — Next Day Menu</h2>
    <div id="menuContainer"></div>
    <div style="margin-top:20px; text-align:right;">
      <button class="btn" id="orderBtn">Confirm Order</button>
    </div>
    <div id="adminBox" style="display:none">
      <h3>Admin — Reports</h3>
      <button class="btn" onclick="generateReport()">Generate Report</button>
    </div>
  </main>
</div>

<div id="toast" class="toast"></div>

<script>
const STORAGE_KEY_MENU = 'menu_v1';
const STORAGE_KEY_SELS = 'sel_v1';
const ADMIN_PASSWORD = 'admin123';
const DEFAULT_MENU = [
  { id:'1', name:'Veg Poha', meal:'breakfast' },
  { id:'2', name:'Rice + Dal', meal:'lunch' },
  { id:'3', name:'Tea & Biscuits', meal:'evening' }
];

let menu = JSON.parse(localStorage.getItem(STORAGE_KEY_MENU) || 'null') || DEFAULT_MENU;
let selections = JSON.parse(localStorage.getItem(STORAGE_KEY_SELS) || '{}');
let currentUser = null;

function saveSelections(){ localStorage.setItem(STORAGE_KEY_SELS, JSON.stringify(selections)); }
function setToast(msg){
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.style.display='flex'; setTimeout(()=>t.style.opacity=1,20);
  setTimeout(()=>{ t.style.opacity=0; setTimeout(()=>t.style.display='none',300)}, 2500);
}


function verifyOTP(){
  const empId = document.getElementById('empId').value.trim();
  const otp = document.getElementById('otp').value.trim();

  
  if(empId === "1001" && otp === "1234"){
    setToast("OTP verified successfully!");
    document.getElementById('otpArea').style.display = 'none';
    document.getElementById('authArea').style.display = 'block';
  } else {
    alert("Invalid Employee ID or OTP. Please try again.");
  }
}

function login(){
  const u = document.getElementById('username').value;
  currentUser = {email:u};
  document.getElementById('authArea').style.display='none';
  document.getElementById('userCard').style.display='block';
  document.getElementById('displayName').textContent = 'Signed in as ' + u;
  renderMenu();
  setToast('Signed in');
}

function loginAsAdmin(){
  const p = prompt('Enter admin password:');
  if(p===ADMIN_PASSWORD){
    currentUser = {admin:true};
    document.getElementById('authArea').style.display='none';
    document.getElementById('userCard').style.display='block';
    document.getElementById('pageTitle').textContent='Admin — Report';
    document.getElementById('adminBox').style.display='block';
    setToast('Admin logged in');
  } else alert('Wrong password');
}

function logout(){
  currentUser=null;
  document.getElementById('authArea').style.display='block';
  document.getElementById('userCard').style.display='none';
  document.getElementById('adminBox').style.display='none';
}

function renderMenu(){
  const c = document.getElementById('menuContainer');
  c.innerHTML='';
  menu.forEach(item=>{
    const div=document.createElement('div');
    div.className='card';
    div.innerHTML=`
      <div style="display:flex;justify-content:space-between;align-items:center">
        <span>${item.name}</span>
        <input type="checkbox" ${selections[item.id]?'checked':''} onchange="toggleSelection('${item.id}')">
      </div>`;
    c.appendChild(div);
  });
}

function toggleSelection(id){
  if(selections[id]) delete selections[id];
  else selections[id]=true;
  saveSelections();
}

function generateReport(){
  alert('Report generated! (Mock)');
  setToast('Report generated');
}

/* ✅ Confirm Order listener */
document.getElementById('orderBtn').addEventListener('click', ()=>{
  if(!currentUser){ alert('Please sign in first'); return; }
  alert("Your meal order has been submitted!");
  setToast('Order confirmed! Notification sent to admin.');

  // Send to backend (optional)
  fetch('save_notification.php', {
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:'message='+encodeURIComponent(currentUser.email+' placed an order')
  });
});

renderMenu();
</script>
</body>
</html>
