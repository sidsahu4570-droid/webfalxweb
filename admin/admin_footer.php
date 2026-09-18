<?php
/**
 * WebFalx Admin Layout Footer
 * Closes workspace tags and loads footer templates
 */
?>
                    </div> <!-- Close admin-content-box -->
                </section> <!-- Close admin-main -->
            </div> <!-- Close admin-layout-grid -->
        </div> <!-- Close admin-dashboard-container -->
    </main> <!-- Close page-content wrapper -->

    <!-- External Animation CDN Libraries (GSAP, ScrollTrigger) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <!-- Custom Client Application Engines with cache busting -->
    <?php
    $js_v = file_exists(__DIR__ . '/../assets/js/main.js') ? filemtime(__DIR__ . '/../assets/js/main.js') : '2.1.0';
    $anim_js_v = file_exists(__DIR__ . '/../assets/js/animations.js') ? filemtime(__DIR__ . '/../assets/js/animations.js') : '2.1.0';
    ?>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js?v=<?php echo $js_v; ?>"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/animations.js?v=<?php echo $anim_js_v; ?>"></script>
</body>
</html>
