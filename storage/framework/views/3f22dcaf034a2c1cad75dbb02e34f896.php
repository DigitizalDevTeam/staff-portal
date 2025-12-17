<!-- Footer -->
<footer class="footer">
    <div class="section-inner">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="footer-logo">
                    <div class="footer-logo-icon">
                        <span>JP</span>
                    </div>
                    <span class="footer-logo-text">JobPortal</span>
                </div>
                <p>Our mission is to deliver unparalleled service, tailored to your unique recruitment needs. Trust us to find the right people for the right results.</p>
            </div>
            
            <div class="footer-col">
                <h4>For Candidates</h4>
                <ul>
                    <li><a href="<?php echo e(route('candidates')); ?>">Browse Jobs</a></li>
                    <li><a href="<?php echo e(route('candidates')); ?>">Candidate Perks</a></li>
                    <li><a href="<?php echo e(route('candidates')); ?>">Work & Live in NZ</a></li>
                    <li><a href="<?php echo e(route('candidates')); ?>">FAQs</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>For Employers</h4>
                <ul>
                    <li><a href="<?php echo e(route('clients')); ?>">Recruitment</a></li>
                    <li><a href="<?php echo e(route('clients')); ?>">Overseas Hiring</a></li>
                    <li><a href="<?php echo e(route('clients')); ?>"">FAQs</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Sectors</h4>
                <ul>
                    <li><a href="<?php echo e(route('candidates')); ?>?type=manufacturing">Manufacturing</a></li>
                    <li><a href="<?php echo e(route('candidates')); ?>?type=logistics">Logistics</a></li>
                    <li><a href="<?php echo e(route('candidates')); ?>?type=agriculture">Agriculture</a></li>
                    <li><a href="<?php echo e(route('candidates')); ?>?type=construction">Construction</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>About Us</h4>
                <ul>
                    <li><a href="<?php echo e(route('contact')); ?>"">Get In Touch</a></li>
                    <li><a href="<?php echo e(route('candidates')); ?>">Our Story</a></li>
                    <li><a href="<?php echo e(route('blog')); ?>"">Blog</a></li>
                    <li><a href="<?php echo e(route('timesheets')); ?>"">Timesheets</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>© <?php echo e(date('Y')); ?> JobPortal. All Rights Reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Terms of Business</a>
                <a href="#">Terms of Website</a>
                <a href="#">Privacy Policy</a>
            </div>
        </div>
    </div>
</footer>

<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/partials/_footer.blade.php ENDPATH**/ ?>