<?php require "restrictions.php"; ?>
<style>
.sidebar {
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  z-index: 100;
  padding: 72px 0 0;
  box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
  z-index: 99;
  width: 200px !important;
}
@media (max-width: 767.98px) {
  .sidebar {
    top: 11.5rem;
    padding: 0;
  }
}
.sidebar .nav-link {
  color: #6b7280;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 16px;
  font-size: 0.95rem;
}
.sidebar .nav-link.active {
  color: #0d6efd;
}
a.active{
  background: #3490dc;
  color: #fff !important;
}
.sidebar .nav-item .nav-link {
    cursor: pointer;
}
#sidebar>div>ul>li>span{
  background: transparent;
  color: #777;
}
#sidebar>div>ul>li>span[aria-expanded="false"]{
  background: transparent;
  color: #777;
}
span.nav-link.active{
  color: #000 !important;
}
.icon.icon-sm {
  height: 1.5rem;
}
.sidebar .material-symbols-outlined{
  font-size: 20px;
  color: inherit;
}
.sidebar .nav-link[aria-expanded=true] .link-arrow{
  transform: rotate(90deg);
  transition: all 0.2s ease;
}
.multi-level.collapse:not(.show){
  overflow: hidden;
  height: 0;
  transition: height 2.66s;
}
.multi-level.collapse.show{
  overflow: inherit;
  height: auto;
  transition: height 2.66s;
}
<?php if($group_own_release){ ?>
  li.nav-item span[aria-controls="rivalcheck"],
  li.nav-item #rivalcheck{
    display: none !important;
  }
<?php } ?>
</style>
<nav id="sidebar" class="user-select-none col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
  <div class="position-sticky">
    <ul class="nav flex-column">
      <?php
        $active2 = strpos($_SERVER['REQUEST_URI'], "applicant") !== false ? " active" : "";
        echo '<li class="nav-item">';
          echo '<a class="nav-link'.$active2.'" href="/applicant.php">';
            echo '<span class="material-symbols-outlined">group</span>';
            echo '<span class="sidebar-text">応募者管理</span>';
          echo '</a>';
        echo '</li>';
        $active2 = strpos($_SERVER['REQUEST_URI'], "movie") !== false ? " active" : "";
        echo '<li class="nav-item">';
          echo '<a class="nav-link'.$active2.'" href="/movie.php">';
            echo '<span class="material-symbols-outlined">movie</span>';
            echo '<span class="sidebar-text">動画管理</span>';
          echo '</a>';
        echo '</li>';
        $active2 = strpos($_SERVER['REQUEST_URI'], "catchup") !== false ? " active" : "";
        echo '<li class="nav-item">';
          echo '<a class="nav-link'.$active2.'" href="/catchup.php">';
            echo '<span class="material-symbols-outlined">visibility</span>';
            echo '<span class="sidebar-text">キャッチアップ視聴</span>';
          echo '</a>';
        echo '</li>';
      ?>
    </ul>
  </div>
</nav>
<script>
  let header_height = document.querySelector("header").clientHeight;
  document.querySelector("#sidebar").style.paddingTop = header_height + "px";
</script>