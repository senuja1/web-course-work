<?php
if(session_status() === PHP_SESSION_NONE){
session_start();
}

require_once '../config/db.php';

/* ─── Cart count ─── */
$_cartCount = 0;
if(isset($_SESSION['user_id']) && function_exists('getCartCount')){
$_cartCount = getCartCount($_SESSION['user_id']);
}

/* ─── Categories ─── */
$_navCats = function_exists('getCategories') ? getCategories() : [];

/* ─── User info ─── */
$_userInitial  = '?';
$_userFullName = 'User';
$_userEmail    = '';

if(isset($_SESSION['user_id'])){
$_userFullName = htmlspecialchars($_SESSION['user_name'] ?? 'User');
$_userInitial  = strtoupper(substr($_userFullName,0,1));
$_userEmail    = htmlspecialchars($_SESSION['user_email'] ?? '');
}

/* ─── Active page detection ─── */
$_curPage = basename($_SERVER['PHP_SELF']);

function _navActive($page){
global $_curPage;
return $_curPage === $page ? 'ts-active' : '';
}
?>
 
<!-- ╔══════════════════════════════════════════════════════╗ -->
<!-- ║          TechStore.lk — Professional Navbar          ║ -->
<!-- ╚══════════════════════════════════════════════════════╝ -->
 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 
<style>
/* ── Reset ──────────────────────────────────────────────── */
*,*::before,*::after{box-sizing:border-box}
 
/* ── Variables (light / dark) ───────────────────────────── */
:root{
  --ts-h:66px;
  --ts-bg:rgba(255,255,255,.92);
  --ts-border:rgba(0,0,0,.07);
  --ts-text:#1d1d1f;
  --ts-text2:#6e6e73;
  --ts-text3:#86868b;
  --ts-surface:#f0f0f5;
  --ts-card:#ffffff;
  --ts-card-border:rgba(0,0,0,.07);
  --ts-card-shadow:0 20px 60px rgba(0,0,0,.13),0 4px 16px rgba(0,0,0,.07);
  --ts-primary:#0071e3;
  --ts-primary-h:#0077ed;
  --ts-danger:#ff3b30;
  --ts-purple:#7c3aed;
  --ts-success:#34c759;
  --ts-r:10px;--ts-r-lg:14px;--ts-r-pill:980px;
  --ts-tr:all .22s cubic-bezier(.4,0,.2,1);
}
[data-theme="dark"]{
  --ts-bg:rgba(10,10,10,.92);
  --ts-border:rgba(255,255,255,.07);
  --ts-text:#f5f5f7;
  --ts-text2:#a1a1a6;
  --ts-text3:#6e6e73;
  --ts-surface:rgba(255,255,255,.06);
  --ts-card:#1c1c1e;
  --ts-card-border:rgba(255,255,255,.08);
  --ts-card-shadow:0 20px 60px rgba(0,0,0,.6),0 4px 16px rgba(0,0,0,.4);
}
 
/* ── Navbar Shell ───────────────────────────────────────── */
.ts-nb{
  position:fixed;top:0;left:0;right:0;z-index:9000;
  height:var(--ts-h);
  background:var(--ts-bg);
  backdrop-filter:saturate(180%) blur(24px);
  -webkit-backdrop-filter:saturate(180%) blur(24px);
  border-bottom:1px solid var(--ts-border);
  font-family:-apple-system,BlinkMacSystemFont,'Inter','Segoe UI',system-ui,sans-serif;
  transition:box-shadow .3s;
}
.ts-nb.ts-scrolled{box-shadow:0 2px 24px rgba(0,0,0,.1)}
body{padding-top:var(--ts-h)!important}
 
.ts-nb-inner{
  display:flex;align-items:center;
  height:100%;max-width:1340px;
  margin:0 auto;padding:0 28px;gap:6px;
}
 
/* ── Brand ──────────────────────────────────────────────── */
.ts-brand{
  display:flex;align-items:center;gap:9px;
  text-decoration:none;flex-shrink:0;margin-right:6px;
}
.ts-brand-icon{
  width:34px;height:34px;border-radius:9px;flex-shrink:0;
  background:linear-gradient(135deg,#0071e3,#7c3aed);
  display:flex;align-items:center;justify-content:center;
  color:#fff;font-size:.88rem;
  box-shadow:0 3px 10px rgba(0,113,227,.35);
  transition:transform .2s;
}
.ts-brand:hover .ts-brand-icon{transform:scale(1.06)}
.ts-brand-text{
  font-size:1.2rem;font-weight:800;color:var(--ts-text);
  letter-spacing:-.025em;white-space:nowrap;line-height:1;
}
.ts-brand-text em{color:var(--ts-primary);font-style:normal}
 
/* ── Desktop Nav Links ──────────────────────────────────── */
.ts-links{display:flex;align-items:center;gap:2px;flex-shrink:0}
.ts-link{
  display:flex;align-items:center;gap:5px;
  padding:7px 12px;border-radius:8px;
  font-size:.875rem;font-weight:500;
  color:var(--ts-text2);text-decoration:none;
  background:none;border:none;cursor:pointer;
  font-family:inherit;white-space:nowrap;
  transition:color .18s,background .18s;
}
.ts-link:hover,.ts-link.ts-active{
  color:var(--ts-text);background:var(--ts-surface);
}
.ts-link.ts-active{font-weight:600}
.ts-chev{font-size:.6rem;transition:transform .25s}
.ts-dd-wrap.ts-open .ts-chev{transform:rotate(180deg)}
 
/* ── Mega Dropdown (Categories) ─────────────────────────── */
.ts-dd-wrap{position:relative}
.ts-mega{
  position:absolute;top:calc(100% + 10px);left:50%;
  transform:translateX(-50%) translateY(-8px);
  min-width:460px;background:var(--ts-card);
  border-radius:var(--ts-r-lg);
  box-shadow:var(--ts-card-shadow);
  border:1px solid var(--ts-card-border);
  opacity:0;pointer-events:none;
  transition:opacity .22s,transform .22s;
  overflow:hidden;z-index:9100;
}
.ts-dd-wrap.ts-open .ts-mega{
  opacity:1;pointer-events:all;
  transform:translateX(-50%) translateY(0);
}
.ts-mega-grid{
  display:grid;grid-template-columns:repeat(4,1fr);
  gap:2px;padding:12px;
}
.ts-cat-item{
  display:flex;flex-direction:column;align-items:center;gap:7px;
  padding:14px 8px;border-radius:10px;
  text-decoration:none;color:var(--ts-text);
  font-size:.76rem;font-weight:600;text-align:center;
  transition:background .15s,color .15s;
}
.ts-cat-item:hover{background:rgba(0,113,227,.08);color:var(--ts-primary)}
.ts-cat-ico{
  width:40px;height:40px;border-radius:10px;
  background:rgba(0,113,227,.09);
  display:flex;align-items:center;justify-content:center;
  font-size:1.1rem;color:var(--ts-primary);
  transition:background .15s,transform .15s;
}
.ts-cat-item:hover .ts-cat-ico{background:rgba(0,113,227,.16);transform:scale(1.08)}
.ts-mega-foot{
  padding:9px 14px;border-top:1px solid var(--ts-border);
  text-align:center;
}
.ts-mega-foot a{
  font-size:.8rem;font-weight:600;color:var(--ts-primary);
  text-decoration:none;display:inline-flex;
  align-items:center;gap:6px;
  padding:6px 16px;border-radius:var(--ts-r-pill);
  transition:background .15s;
}
.ts-mega-foot a:hover{background:rgba(0,113,227,.08)}
 
/* ── Search Bar ─────────────────────────────────────────── */
.ts-search{
  flex:1;max-width:420px;min-width:0;
  position:relative;margin:0 8px;
}
.ts-search-ico{
  position:absolute;left:13px;top:50%;transform:translateY(-50%);
  color:var(--ts-text3);font-size:.8rem;pointer-events:none;
}
.ts-search-inp{
  width:100%;padding:9px 16px 9px 38px;
  border-radius:var(--ts-r);
  border:1.5px solid var(--ts-border);
  background:var(--ts-surface);
  color:var(--ts-text);font-size:.875rem;
  font-family:inherit;outline:none;
  transition:var(--ts-tr);
}
.ts-search-inp:focus{
  border-color:var(--ts-primary);
  background:var(--ts-card);
  box-shadow:0 0 0 3px rgba(0,113,227,.14);
}
.ts-search-inp::placeholder{color:var(--ts-text3)}
 
/* ── Right Action Icons ─────────────────────────────────── */
.ts-actions{display:flex;align-items:center;gap:4px;flex-shrink:0;margin-left:4px}
.ts-ico{
  width:38px;height:38px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  color:var(--ts-text2);background:transparent;
  border:none;cursor:pointer;font-size:1rem;
  position:relative;transition:var(--ts-tr);
  text-decoration:none;font-family:inherit;
}
.ts-ico:hover{background:var(--ts-surface);color:var(--ts-text)}
 
/* Cart badge */
.ts-cart-badge{
  position:absolute;top:0;right:0;
  width:18px;height:18px;border-radius:50%;
  background:var(--ts-primary);color:#fff;
  font-size:.6rem;font-weight:800;
  display:flex;align-items:center;justify-content:center;
  border:2px solid var(--ts-bg);
  transition:transform .2s;
}
.ts-cart-badge.ts-hidden{display:none}
.ts-ico:hover .ts-cart-badge{transform:scale(1.15)}
 
/* Ghost / Primary buttons */
.ts-btn-ghost{
  display:flex;align-items:center;gap:6px;
  padding:7px 14px;border-radius:8px;
  font-size:.85rem;font-weight:600;
  color:var(--ts-text);text-decoration:none;
  white-space:nowrap;transition:var(--ts-tr);
}
.ts-btn-ghost:hover{background:var(--ts-surface)}
.ts-btn-primary{
  display:flex;align-items:center;gap:6px;
  padding:8px 18px;border-radius:var(--ts-r-pill);
  font-size:.85rem;font-weight:700;
  color:#fff;text-decoration:none;
  background:linear-gradient(135deg,#0071e3,#5b21b6);
  box-shadow:0 3px 12px rgba(0,113,227,.3);
  white-space:nowrap;transition:var(--ts-tr);
}
.ts-btn-primary:hover{
  opacity:.9;transform:translateY(-1px);
  box-shadow:0 6px 20px rgba(0,113,227,.4);color:#fff;
}
 
/* ── Avatar ─────────────────────────────────────────────── */
.ts-av{
  width:34px;height:34px;border-radius:50%;flex-shrink:0;
  background:linear-gradient(135deg,#0071e3,#7c3aed);
  color:#fff;font-size:.85rem;font-weight:800;
  display:flex;align-items:center;justify-content:center;
  box-shadow:0 2px 8px rgba(0,113,227,.3);
  text-transform:uppercase;
}
.ts-av-lg{width:46px;height:46px;font-size:1.1rem}
 
/* ── User Trigger Button ────────────────────────────────── */
.ts-user-wrap{position:relative}
.ts-user-btn{
  display:flex;align-items:center;gap:8px;
  padding:5px 12px 5px 5px;border-radius:24px;
  background:transparent;
  border:1.5px solid var(--ts-border);
  cursor:pointer;font-family:inherit;
  transition:var(--ts-tr);max-width:210px;
}
.ts-user-btn:hover{
  border-color:var(--ts-primary);
  background:rgba(0,113,227,.04);
  box-shadow:0 0 0 3px rgba(0,113,227,.1);
}
.ts-user-btn.ts-open{
  border-color:var(--ts-primary);
  background:rgba(0,113,227,.06);
  box-shadow:0 0 0 3px rgba(0,113,227,.12);
}
.ts-user-meta{display:flex;flex-direction:column;align-items:flex-start;min-width:0}
.ts-uname{
  font-size:.8rem;font-weight:700;
  color:var(--ts-text);white-space:nowrap;
  overflow:hidden;text-overflow:ellipsis;max-width:100px;
}
.ts-urole{
  font-size:.68rem;font-weight:500;
  color:var(--ts-text2);display:flex;align-items:center;gap:4px;
}
.ts-uchev{font-size:.58rem;color:var(--ts-text2);transition:transform .25s}
.ts-user-btn.ts-open .ts-uchev{transform:rotate(180deg)}
 
/* ── User Dropdown Panel ────────────────────────────────── */
.ts-user-drop{
  position:absolute;top:calc(100% + 10px);right:0;
  min-width:260px;
  background:var(--ts-card);
  border-radius:var(--ts-r-lg);
  box-shadow:var(--ts-card-shadow);
  border:1px solid var(--ts-card-border);
  overflow:hidden;z-index:9100;
  opacity:0;pointer-events:none;
  transform:translateY(-10px) scale(.97);
  transform-origin:top right;
  transition:opacity .22s,transform .22s;
}
.ts-user-wrap.ts-open .ts-user-drop{
  opacity:1;pointer-events:all;
  transform:translateY(0) scale(1);
}
 
/* Drop head */
.ts-drop-head{
  display:flex;align-items:center;gap:12px;
  padding:16px 18px 13px;
}
.ts-drop-name{font-size:.9rem;font-weight:700;color:var(--ts-text)}
.ts-drop-email{font-size:.73rem;color:var(--ts-text2);margin-top:2px;word-break:break-all}
 
.ts-drop-div{height:1px;background:var(--ts-border);margin:0}
.ts-drop-sec{padding:5px 7px}
 
/* Drop items */
.ts-drop-item{
  display:flex;align-items:center;gap:10px;
  padding:9px 11px;border-radius:9px;
  font-size:.855rem;font-weight:500;
  color:var(--ts-text);text-decoration:none;
  transition:background .15s;cursor:pointer;
}
.ts-drop-item:hover{background:var(--ts-surface)}
.ts-drop-ico{
  width:30px;height:30px;border-radius:7px;
  background:var(--ts-surface);
  display:flex;align-items:center;justify-content:center;
  font-size:.78rem;color:var(--ts-primary);flex-shrink:0;
  transition:background .15s;
}
.ts-drop-item:hover .ts-drop-ico{background:rgba(0,113,227,.14)}
.ts-drop-badge{
  margin-left:auto;min-width:20px;height:20px;
  padding:0 5px;border-radius:10px;
  background:var(--ts-primary);color:#fff;
  font-size:.63rem;font-weight:800;
  display:flex;align-items:center;justify-content:center;
}
.ts-badge-admin{background:var(--ts-purple)}
.ts-drop-item.ts-admin .ts-drop-ico{color:var(--ts-purple);background:rgba(124,58,237,.09)}
.ts-drop-item.ts-admin:hover .ts-drop-ico{background:rgba(124,58,237,.18)}
.ts-drop-item.ts-logout{color:var(--ts-danger)}
.ts-drop-item.ts-logout .ts-drop-ico{color:var(--ts-danger);background:rgba(255,59,48,.08)}
.ts-drop-item.ts-logout:hover{background:rgba(255,59,48,.05)}
.ts-drop-item.ts-logout:hover .ts-drop-ico{background:rgba(255,59,48,.15)}
 
/* ── Mobile Search Slide-down ───────────────────────────── */
.ts-mob-search{
  overflow:hidden;max-height:0;
  transition:max-height .3s ease,padding .3s ease;
  border-top:0 solid var(--ts-border);
}
.ts-mob-search.ts-open{max-height:70px;padding-bottom:10px;border-top-width:1px}
.ts-mob-search-inner{position:relative;margin:10px 20px 0}
.ts-mob-search-inner i{
  position:absolute;left:13px;top:50%;transform:translateY(-50%);
  color:var(--ts-text3);font-size:.8rem;pointer-events:none;
}
.ts-mob-search-inner .ts-search-inp{padding-left:38px}
.ts-mob-s-btn{display:none}
 
/* ── Hamburger ──────────────────────────────────────────── */
.ts-ham{
  display:none;flex-direction:column;justify-content:center;
  align-items:center;gap:5px;
  width:38px;height:38px;border-radius:50%;
  background:transparent;border:none;cursor:pointer;
  transition:background .2s;
}
.ts-ham:hover{background:var(--ts-surface)}
.ts-ham span{
  display:block;width:20px;height:2px;
  background:var(--ts-text);border-radius:2px;
  transition:transform .3s,opacity .3s,width .3s;
  transform-origin:center;
}
.ts-ham.ts-open span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.ts-ham.ts-open span:nth-child(2){opacity:0;width:0}
.ts-ham.ts-open span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
 
/* ── Mobile Drawer ──────────────────────────────────────── */
.ts-overlay{
  position:fixed;inset:0;
  background:rgba(0,0,0,.45);
  backdrop-filter:blur(3px);
  z-index:9200;opacity:0;pointer-events:none;
  transition:opacity .3s;
}
.ts-overlay.ts-open{opacity:1;pointer-events:all}
.ts-drawer{
  position:fixed;top:0;left:0;bottom:0;
  width:300px;max-width:88vw;
  background:var(--ts-card);z-index:9300;
  display:flex;flex-direction:column;
  transform:translateX(-100%);
  transition:transform .32s cubic-bezier(.4,0,.2,1);
  box-shadow:4px 0 32px rgba(0,0,0,.2);
}
.ts-drawer.ts-open{transform:translateX(0)}
.ts-drawer-top{
  display:flex;align-items:center;
  justify-content:space-between;
  padding:16px 18px;
  border-bottom:1px solid var(--ts-border);
}
.ts-drawer-user{
  display:flex;align-items:center;gap:12px;
  padding:14px 18px;
  background:linear-gradient(135deg,rgba(0,113,227,.05),rgba(124,58,237,.05));
  border-bottom:1px solid var(--ts-border);
}
.ts-drawer-uname{font-weight:700;font-size:.88rem;color:var(--ts-text)}
.ts-drawer-uemail{font-size:.72rem;color:var(--ts-text2);margin-top:1px}
.ts-drawer-nav{flex:1;overflow-y:auto;padding:8px 10px}
.ts-drawer-nav a{
  display:flex;align-items:center;gap:11px;
  padding:11px 12px;border-radius:9px;
  font-size:.88rem;font-weight:500;
  color:var(--ts-text);text-decoration:none;
  transition:background .15s;margin-bottom:1px;
}
.ts-drawer-nav a:hover{background:var(--ts-surface)}
.ts-drawer-nav a i{width:18px;text-align:center;color:var(--ts-primary);flex-shrink:0}
.ts-drawer-nav a.ts-danger-link{color:var(--ts-danger)}
.ts-drawer-nav a.ts-danger-link i{color:var(--ts-danger)}
.ts-drawer-sec{
  font-size:.68rem;font-weight:700;text-transform:uppercase;
  letter-spacing:.1em;color:var(--ts-text2);
  padding:12px 12px 4px;
}
.ts-badge-inline{
  margin-left:auto;min-width:20px;height:20px;
  padding:0 5px;border-radius:10px;
  background:var(--ts-primary);color:#fff;
  font-size:.62rem;font-weight:800;
  display:flex;align-items:center;justify-content:center;
}
 
/* ── Responsive ─────────────────────────────────────────── */
@media(max-width:1060px){
  .ts-links{display:none}
  .ts-ham{display:flex}
  .ts-mob-s-btn{display:flex}
}
@media(max-width:700px){
  .ts-search{display:none}
  .ts-btn-ghost,.ts-btn-primary{display:none}
  .ts-user-meta{display:none}
  .ts-user-btn{padding:5px;border-radius:50%;border:none}
  .ts-user-btn:hover,.ts-user-btn.ts-open{background:var(--ts-surface);box-shadow:none;border:none}
  .ts-user-drop{right:-8px;min-width:240px}
}
@media(max-width:440px){
  .ts-nb-inner{padding:0 14px;gap:4px}
  .ts-brand-text{font-size:1rem}
}
 
/* ── Cart badge pop animation ───────────────────────────── */
@keyframes ts-badge-pop{0%{transform:scale(1)}50%{transform:scale(1.45)}100%{transform:scale(1)}}
</style>
 
<!-- ══ NAVBAR ═══════════════════════════════════════════════ -->
<nav class="ts-nb" id="tsNb">
  <div class="ts-nb-inner">
 
    <!-- Brand -->
    <a href="index.php" class="ts-brand">
      <div class="ts-brand-icon"><i class="fas fa-bolt"></i></div>
      <span class="ts-brand-text">TechStore<em>.lk</em></span>
    </a>
 
    <!-- Desktop links -->
    <div class="ts-links">
      <a href="index.php"    class="ts-link <?= _navActive('index.php') ?>">Home</a>
      <a href="products.php" class="ts-link <?= _navActive('products.php') ?>">Products</a>
 
      <!-- Categories mega-drop -->
      <?php if(!empty($_navCats)): ?>
      <div class="ts-dd-wrap" id="tsCatWrap">
        <button class="ts-link" id="tsCatBtn" aria-expanded="false">
          Categories <i class="fas fa-chevron-down ts-chev"></i>
        </button>
        <div class="ts-mega" id="tsMega" role="menu">
          <div class="ts-mega-grid">
            <?php foreach($_navCats as $c): ?>
            <a href="products.php?category=<?= $c['slug'] ?>" class="ts-cat-item" role="menuitem">
              <div class="ts-cat-ico"><i class="fas <?= $c['icon'] ?>"></i></div>
              <span><?= htmlspecialchars($c['name']) ?></span>
            </a>
            <?php endforeach; ?>
          </div>
          <div class="ts-mega-foot">
            <a href="products.php"><i class="fas fa-th-large"></i> Browse All Products</a>
          </div>
        </div>
      </div>
      <?php endif; ?>
 
      <a href="about.php"   class="ts-link <?= _navActive('about.php') ?>">About</a>
      <a href="contact.php" class="ts-link <?= _navActive('contact.php') ?>">Contact</a>
    </div>
 
    <!-- Search bar -->
    <div class="ts-search">
      <i class="fas fa-search ts-search-ico"></i>
      <input type="text" class="ts-search-inp" placeholder="Search products, brands…"
             id="tsSearchInp" autocomplete="off">
    </div>
 
    <!-- Right actions -->
    <div class="ts-actions">
 
      <!-- Theme toggle -->
      <button class="ts-ico" id="tsTheme" title="Toggle theme" aria-label="Toggle dark mode">
        <i class="fas fa-moon"></i>
      </button>
 
      <!-- Mobile search toggle -->
      <button class="ts-ico ts-mob-s-btn" id="tsMobSBtn" aria-label="Search">
        <i class="fas fa-search"></i>
      </button>
 
      <!-- Cart -->
      <a href="cart.php" class="ts-ico" title="Cart" aria-label="Shopping cart">
        <i class="fas fa-shopping-bag"></i>
        <span class="ts-cart-badge <?= $_cartCount < 1 ? 'ts-hidden' : '' ?>"
              id="tsCartBadge"><?= $_cartCount ?></span>
      </a>
 
      <?php if(isset($_SESSION['user_id'])): ?>
      <!-- ══ USER DROPDOWN ══════════════════════════════════ -->
      <div class="ts-user-wrap" id="tsUserWrap">
        <button class="ts-user-btn" id="tsUserBtn" aria-expanded="false" aria-haspopup="true">
          <div class="ts-av"><?= $_userInitial ?></div>
          <div class="ts-user-meta">
            <span class="ts-uname"><?= $_userFullName ?></span>
            <span class="ts-urole">My Account <i class="fas fa-chevron-down ts-uchev" id="tsUChev"></i></span>
          </div>
        </button>
 
        <div class="ts-user-drop" id="tsUserDrop" role="menu">
          <!-- Head -->
          <div class="ts-drop-head">
            <div class="ts-av ts-av-lg"><?= $_userInitial ?></div>
            <div>
              <div class="ts-drop-name"><?= $_userFullName ?></div>
              <?php if($_userEmail): ?>
              <div class="ts-drop-email"><?= $_userEmail ?></div>
              <?php endif; ?>
            </div>
          </div>
          <div class="ts-drop-div"></div>
 
          <!-- Main links -->
          <div class="ts-drop-sec">
            <a href="index.php" class="ts-drop-item" role="menuitem">
              <span class="ts-drop-ico"><i class="fas fa-home"></i></span>
              <span>Home</span>
            </a>
            <a href="cart.php" class="ts-drop-item" role="menuitem">
              <span class="ts-drop-ico"><i class="fas fa-shopping-bag"></i></span>
              <span>My Cart</span>
              <?php if($_cartCount > 0): ?>
              <span class="ts-drop-badge"><?= $_cartCount ?></span>
              <?php endif; ?>
            </a>
            <a href="orders.php" class="ts-drop-item" role="menuitem">
              <span class="ts-drop-ico"><i class="fas fa-box-open"></i></span>
              <span>My Orders</span>
            </a>
            <a href="products.php?featured=1" class="ts-drop-item" role="menuitem">
              <span class="ts-drop-ico"><i class="fas fa-tag"></i></span>
              <span>Deals &amp; Offers</span>
            </a>
          </div>
          <div class="ts-drop-div"></div>
 
          <!-- Admin link (only if admin session) -->
          <?php if(isset($_SESSION['admin_id'])): ?>
          <div class="ts-drop-sec">
            <a href="admin/dashboard.php" class="ts-drop-item ts-admin" role="menuitem">
              <span class="ts-drop-ico"><i class="fas fa-shield-alt"></i></span>
              <span>Admin Panel</span>
              <span class="ts-drop-badge ts-badge-admin">Admin</span>
            </a>
          </div>
          <div class="ts-drop-div"></div>
          <?php endif; ?>
 
          <!-- Logout -->
          <div class="ts-drop-sec">
            <a href="logout.php" class="ts-drop-item ts-logout" role="menuitem">
              <span class="ts-drop-ico"><i class="fas fa-sign-out-alt"></i></span>
              <span>Sign Out</span>
            </a>
          </div>
        </div>
      </div>
 
         <?php else: ?>

        <a href="login.php" class="ts-btn-ghost">
        <i class="fas fa-user"></i> Login
        </a>

         <a href="register.php" class="ts-btn-primary">
         <i class="fas fa-user-plus"></i> Register
         </a>

         <a href="../admin/login.php" class="ts-btn-ghost">
         <i class="fas fa-shield-alt"></i> Admin
         </a>

<?php endif; ?>
      <!-- Hamburger -->
      <button class="ts-ham" id="tsHam" aria-label="Open menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
 
  <!-- Mobile search slide-down -->
  <div class="ts-mob-search" id="tsMobSearch">
    <div class="ts-mob-search-inner">
      <i class="fas fa-search"></i>
      <input type="text" class="ts-search-inp" placeholder="Search products…">
    </div>
  </div>
</nav>
 
<!-- ══ DRAWER OVERLAY ════════════════════════════════════════ -->
<div class="ts-overlay" id="tsOverlay"></div>
 
<!-- ══ MOBILE DRAWER ════════════════════════════════════════ -->
<div class="ts-drawer" id="tsDrawer" aria-hidden="true">
  <div class="ts-drawer-top">
    <a href="index.php" class="ts-brand" style="font-size:.95rem">
      <div class="ts-brand-icon" style="width:28px;height:28px;font-size:.75rem"><i class="fas fa-bolt"></i></div>
      <span class="ts-brand-text">TechStore<em>.lk</em></span>
    </a>
    <button class="ts-ico" id="tsDrawerClose" aria-label="Close menu"><i class="fas fa-times"></i></button>
  </div>
 
  <?php if(isset($_SESSION['user_id'])): ?>
  <div class="ts-drawer-user">
    <div class="ts-av"><?= $_userInitial ?></div>
    <div>
      <div class="ts-drawer-uname"><?= $_userFullName ?></div>
      <?php if($_userEmail): ?>
      <div class="ts-drawer-uemail"><?= $_userEmail ?></div>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
 
  <nav class="ts-drawer-nav">
    <a href="index.php"><i class="fas fa-home"></i> Home</a>
    <a href="products.php"><i class="fas fa-th-large"></i> All Products</a>
    <a href="products.php?featured=1"><i class="fas fa-tag"></i> Deals &amp; Offers</a>
    <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
    <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
 
    <?php if(!empty($_navCats)): ?>
    <div class="ts-drawer-sec">Categories</div>
    <?php foreach($_navCats as $c): ?>
    <a href="products.php?category=<?= $c['slug'] ?>">
      <i class="fas <?= $c['icon'] ?>"></i> <?= htmlspecialchars($c['name']) ?>
    </a>
    <?php endforeach; ?>
    <?php endif; ?>
 
    <?php if(isset($_SESSION['user_id'])): ?>
    <div class="ts-drawer-sec">My Account</div>
    <a href="cart.php" style="display:flex;justify-content:space-between;align-items:center">
      <span><i class="fas fa-shopping-bag" style="width:18px;color:var(--ts-primary)"></i> My Cart</span>
      <?php if($_cartCount > 0): ?><span class="ts-badge-inline"><?= $_cartCount ?></span><?php endif; ?>
    </a>
    <a href="orders.php"><i class="fas fa-box-open"></i> My Orders</a>
    <?php if(isset($_SESSION['admin_id'])): ?>
    <a href="admin/dashboard.php"><i class="fas fa-shield-alt" style="color:var(--ts-purple)"></i> Admin Panel</a>
    <?php endif; ?>
    <a href="logout.php" class="ts-danger-link"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
    <?php else: ?>
    <div class="ts-drawer-sec">Account</div>
    <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
    <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
    <?php endif; ?>
  </nav>
</div>
 
<!-- ══ NAVBAR JAVASCRIPT ═════════════════════════════════════ -->
<script>
(function(){
  'use strict';
 
  /* Elements */
  var nb        = document.getElementById('tsNb');
  var themeBtn  = document.getElementById('tsTheme');
  var catWrap   = document.getElementById('tsCatWrap');
  var catBtn    = document.getElementById('tsCatBtn');
  var userWrap  = document.getElementById('tsUserWrap');
  var userBtn   = document.getElementById('tsUserBtn');
  var ham       = document.getElementById('tsHam');
  var drawer    = document.getElementById('tsDrawer');
  var overlay   = document.getElementById('tsOverlay');
  var dClose    = document.getElementById('tsDrawerClose');
  var mobSBtn   = document.getElementById('tsMobSBtn');
  var mobSearch = document.getElementById('tsMobSearch');
  var searchInp = document.getElementById('tsSearchInp');
 
  /* ── Scroll shadow ──── */
  if(nb) window.addEventListener('scroll', function(){
    nb.classList.toggle('ts-scrolled', window.scrollY > 8);
  }, {passive:true});
 
  /* ── Theme ──────────── */
  function applyTheme(t){
    document.documentElement.setAttribute('data-theme', t);
    localStorage.setItem('ts_theme', t);
    if(themeBtn){
      themeBtn.querySelector('i').className = t==='dark' ? 'fas fa-sun' : 'fas fa-moon';
      themeBtn.title = t==='dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode';
    }
  }
  applyTheme(localStorage.getItem('ts_theme') || 'light');
  if(themeBtn) themeBtn.addEventListener('click', function(){
    applyTheme(document.documentElement.getAttribute('data-theme')==='dark' ? 'light' : 'dark');
  });
 
  /* ── Open / close helpers ─ */
  function open(wrap, btn){ wrap.classList.add('ts-open'); btn && btn.setAttribute('aria-expanded','true'); btn && btn.classList.add('ts-open'); }
  function close(wrap, btn){ wrap.classList.remove('ts-open'); btn && btn.setAttribute('aria-expanded','false'); btn && btn.classList.remove('ts-open'); }
  function toggle(wrap, btn){ wrap.classList.contains('ts-open') ? close(wrap,btn) : open(wrap,btn); }
 
  /* ── Categories dropdown ─ */
  var catTimer;
  if(catWrap && catBtn){
    catBtn.addEventListener('click', function(e){
      e.stopPropagation();
      if(userWrap) close(userWrap, userBtn);
      toggle(catWrap, catBtn);
    });
    catWrap.addEventListener('mouseenter', function(){ clearTimeout(catTimer); open(catWrap, catBtn); });
    catWrap.addEventListener('mouseleave', function(){ catTimer = setTimeout(function(){ close(catWrap, catBtn); }, 180); });
    catBtn.addEventListener('keydown', function(e){
      if(e.key==='Escape'){ close(catWrap,catBtn); catBtn.focus(); }
    });
  }
 
  /* ── User dropdown ─────── */
  if(userWrap && userBtn){
    userBtn.addEventListener('click', function(e){
      e.stopPropagation();
      if(catWrap) close(catWrap, catBtn);
      toggle(userWrap, userBtn);
    });
    userBtn.addEventListener('keydown', function(e){
      if(e.key==='Escape'){ close(userWrap,userBtn); userBtn.focus(); }
    });
    /* Arrow key nav inside dropdown */
    var drop = document.getElementById('tsUserDrop');
    if(drop) drop.addEventListener('keydown', function(e){
      var items = Array.from(drop.querySelectorAll('.ts-drop-item'));
      var idx = items.indexOf(document.activeElement);
      if(e.key==='ArrowDown'){ e.preventDefault(); items[Math.min(idx+1, items.length-1)] && items[Math.min(idx+1, items.length-1)].focus(); }
      if(e.key==='ArrowUp'  ){ e.preventDefault(); idx<=0 ? userBtn.focus() : items[Math.max(idx-1,0)].focus(); }
      if(e.key==='Escape'   ){ close(userWrap,userBtn); userBtn.focus(); }
    });
  }
 
  /* ── Close all on outside click ─ */
  document.addEventListener('click', function(e){
    if(catWrap  && !catWrap.contains(e.target))  close(catWrap,  catBtn);
    if(userWrap && !userWrap.contains(e.target)) close(userWrap, userBtn);
  });
 
  /* ── Escape key ────────── */
  document.addEventListener('keydown', function(e){
    if(e.key!=='Escape') return;
    if(catWrap)  close(catWrap,  catBtn);
    if(userWrap) close(userWrap, userBtn);
    closeDrawer();
  });
 
  /* ── Drawer ────────────── */
  function openDrawer(){
    drawer  && drawer.classList.add('ts-open');
    drawer  && drawer.setAttribute('aria-hidden','false');
    overlay && overlay.classList.add('ts-open');
    ham     && ham.classList.add('ts-open');
    ham     && ham.setAttribute('aria-expanded','true');
    document.body.style.overflow='hidden';
  }
  function closeDrawer(){
    drawer  && drawer.classList.remove('ts-open');
    drawer  && drawer.setAttribute('aria-hidden','true');
    overlay && overlay.classList.remove('ts-open');
    ham     && ham.classList.remove('ts-open');
    ham     && ham.setAttribute('aria-expanded','false');
    document.body.style.overflow='';
  }
  if(ham)     ham.addEventListener('click',     function(){ drawer.classList.contains('ts-open') ? closeDrawer() : openDrawer(); });
  if(dClose)  dClose.addEventListener('click',  closeDrawer);
  if(overlay) overlay.addEventListener('click', closeDrawer);
 
  /* Swipe left to close drawer */
  if(drawer){
    var sx, sy;
    drawer.addEventListener('touchstart', function(e){ sx=e.touches[0].clientX; sy=e.touches[0].clientY; }, {passive:true});
    drawer.addEventListener('touchend',   function(e){
      if(sx - e.changedTouches[0].clientX > 60 && Math.abs(sy - e.changedTouches[0].clientY) < 40) closeDrawer();
    }, {passive:true});
  }
 
  /* ── Mobile search toggle ─ */
  if(mobSBtn && mobSearch){
    mobSBtn.addEventListener('click', function(e){
      e.stopPropagation();
      var opened = mobSearch.classList.toggle('ts-open');
      mobSBtn.querySelector('i').className = opened ? 'fas fa-times' : 'fas fa-search';
      if(opened){ var inp = mobSearch.querySelector('input'); setTimeout(function(){ inp && inp.focus(); }, 80); }
    });
  }
 
  /* ── Search — press Enter ─ */
  document.querySelectorAll('.ts-search-inp').forEach(function(inp){
    inp.addEventListener('keydown', function(e){
      if(e.key==='Enter'){
        var q = inp.value.trim();
        if(q) window.location.href = 'products.php?search=' + encodeURIComponent(q);
      }
      if(e.key==='Escape') inp.blur();
    });
  });
 
  /* ── Cart badge update (callable globally) ─ */
  window.updateCartBadge = function(n){
    var b = document.getElementById('tsCartBadge');
    if(!b) return;
    if(n > 0){
      b.textContent = n > 99 ? '99+' : n;
      b.classList.remove('ts-hidden');
      b.style.animation='none';
      requestAnimationFrame(function(){ b.style.animation='ts-badge-pop .35s ease'; });
    } else {
      b.classList.add('ts-hidden');
    }
  };
 
}());
</script>