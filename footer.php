</main>
<footer class="site-footer">
    <p>&copy; <?php echo date('Y'); ?> Smart Tours &amp; Travels. Made for journeys worth remembering.</p>
</footer>
<script>
// Remote destination photography gracefully falls back to the image included in this project.
(function(){
  function swap(img){
    if(img.dataset.backup && !img.dataset.triedBackup){img.dataset.triedBackup="1";img.src=img.dataset.backup;return;}
    if(img.dataset.fallback && img.src.indexOf(img.dataset.fallback)===-1){img.src=img.dataset.fallback;}
  }
  document.querySelectorAll("img[data-fallback]").forEach(function(img){
    img.addEventListener("error",function(){swap(img);});
    // image already failed before this script ran
    if(img.complete && img.naturalWidth===0){swap(img);}
    // image stuck loading (slow/blocked network): try backup after 7s, then local fallback after 14s
    setTimeout(function(){if(!img.complete||img.naturalWidth===0){swap(img);}},7000);
    setTimeout(function(){if(!img.complete||img.naturalWidth===0){swap(img);}},14000);
  });
})();
// Close the mobile navigation after choosing a page.
document.querySelectorAll(".site-header nav a").forEach(function(link){link.addEventListener("click",function(){var toggle=document.getElementById("nav-toggle");if(toggle)toggle.checked=false;});});
</script>
</body>
</html>
