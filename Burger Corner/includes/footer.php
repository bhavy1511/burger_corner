    </main>
    <footer class="custom-footer">
        <div class="container">
            <div class="row">
                <!-- Column 1: Info -->
                <div class="col-lg-2 col-md-4 mb-4">
                    <h6 class="footer-heading text-uppercase">B-CORNER® INFO</h6>
                    <ul class="footer-links">
                        <li><a href="#">About BURGER-CORNER®</a></li>
                        <li><a href="#">Fresh Taste</a></li>
                        <li><a href="#">Investor Relations</a></li>
                        <li><a href="#">Fssai</a></li>
                    </ul>
                </div>

                <!-- Column 2: Contact -->
                <div class="col-lg-3 col-md-4 mb-4">
                    <h6 class="footer-heading text-uppercase">CONTACT</h6>
                    <ul class="footer-links">
                        <li><a href="#">FAQ's & Support</a></li>
                        <li><a href="#">Write to us :</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Customer Care</a></li>
                        <li><a href="#">Supply Chain Queries</a></li>
                        <li><a href="#">Investor Relations</a></li>
                        <li><a href="#">Franchising</a></li>
                    </ul>
                </div>

                <!-- Column 3: Cares -->
                <div class="col-lg-3 col-md-4 mb-4 text-center">
                    <h6 class="footer-heading text-uppercase">BURGER-CORNER® CARES</h6>
                    <ul class="footer-links">
                        <li><a href="#">Nutrition Information</a></li>
                        <li><a href="#">Creating Brighter Futures</a></li>
                        <li><a href="#">Trust & Taste</a></li>
                        <li><a href="#">COVID-19 Safety</a></li>
                    </ul>
                </div>

                <!-- Column 4: Legal -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="footer-heading text-uppercase">LEGAL</h6>
                    <ul class="footer-links">
                        <li><a href="#">Terms & Conditions</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Promotional T & C</a></li>
                        <li><a href="#">Compliance</a></li>
                    </ul>
                </div>

                <!-- Column 5: Download -->
                <div class="col-lg-2 col-md-6 mb-4 text-center text-lg-end">
                    <h6 class="footer-heading text-uppercase">DOWNLOAD OUR APP</h6>
                    <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="App Store" class="app-badge"></a>
                    <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play" class="app-badge"></a>
                </div>
            </div>

            <!-- Bottom Row -->
            <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center">
                <div class="mb-3 mb-md-0">
                    <i class="fa-solid fa-burger fs-3 text-danger me-2"></i>
                </div>
                <div class="text-secondary small text-center flex-grow-1 px-3">
                    TM & © 2026 BURGER CORNER COMPANY. All Rights Reserved.
                </div>
                <div class="social-icons">
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
    <script>
        (function() {
            const emailjsPublicKey = 'uKKqRYQSPcVkokaOg';
            if (emailjsPublicKey.indexOf('YOUR_') === 0) {
                console.error('EmailJS public key is not configured in includes/footer.php.');
                return;
            }

            emailjs.init(emailjsPublicKey);

            if (window.emailjsResetEmailPayload) {
                const payload = window.emailjsResetEmailPayload;
                emailjs.send(payload.service_id, payload.template_id, payload.template_params)
                    .then(function(response) {
                        console.log('Password reset email sent via EmailJS:', response.status, response.text);
                    })
                    .catch(function(error) {
                        console.error('EmailJS error:', error);
                        const details = error && (error.text || error.message || JSON.stringify(error));
                        alert('Unable to send reset email. ' + (details ? 'Error: ' + details : 'Please contact support or try again later.'));
                    });
            }
        })();
    </script>
    <script src="js/validation.js"></script>

    </body>

    </html>