
<div class="mil-wrapper">

        <!-- banner -->
        <div class="mil-banner-sm mil-deep-bg" dir="rtl">
            <img src="img/deco/map.png" alt="background" class="mil-background-image">
            <div class="mil-deco mil-deco-accent" style="top: 47%; left: 10%; transform: rotate(90deg)"></div>
            <div class="mil-banner-content">
                <div class="container mil-relative">
                    <ul class="mil-breadcrumbs mil-mb-30">
                        <li><a href="home.php">الرئيسية</a></li>
                        <li><a href="contact.html">تواصل معنا</a></li>
                    </ul>
                    <h2 class="mil-uppercase">تواصل معنا لمناقشة فرصتك</h2>
                </div>
            </div>
        </div>
        <!-- banner end -->

        <!-- contact -->
        <section class="mil-contact mil-p-120-0" >
            <div class="container" dir="rtl">
                <div class="row justify-content-between">
                    <div class="col-lg-8 col-xl-8 mil-mb-120">

                        <form method="POST" id="contactForm" name="contactForm" onsubmit="event.preventDefault(); validateAndSend();" enctype="multipart/form-data">

                            <h4 class="mil-mb-60"><span class="mil-accent">01.</span> معلوماتك الشخصية</h4>

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mil-input-frame mil-dark-input mil-mb-30">
                                        <label class="mil-h6 mil-dark"><span>الاسم الأول</span></label>
                                        <input type="text" name="first_name" required placeholder="الأسم الأول">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mil-input-frame mil-dark-input mil-mb-30">
                                        <label class="mil-h6"><span>الاسم الأخير</span></label>
                                        <input type="text" name="last_name" required placeholder="الأسم الأخير">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mil-input-frame mil-dark-input mil-mb-30">
                                        <label class="mil-h6"><span>البريد الإلكتروني</span></label>
                                        <input type="email" name="email" required placeholder="example@domain.com">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mil-input-frame mil-dark-input mil-mb-30">
                                        <label class="mil-h6"><span>رقم الهاتف</span></label>
                                        <input type="tel" name="phone" placeholder="أدخل رقم الهاتف">
                                    </div>
                                </div>
                            </div>

                            <h4 class="mil-mb-60"><span class="mil-accent">02.</span> تفاصيل مشروعك</h4>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="mil-input-frame mil-dark-input mil-mb-30">
                                        <label class="mil-h6"><span>وصف المشروع</span></label>
                                        <textarea placeholder="شاركنا تفاصيل مشروعك" name="message" class="mil-shortened"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mil-attach-frame mil-dark mil-mb-30">
                                        <i class="fas fa-paperclip"></i>
                                        <label class="mil-custom-file-input">
                                            <span>إرفاق ملف</span>
                                            <input
                                                    type="file"
                                                    name="userfile"
                                                    id="mil-file-input"
                                                    accept="application/msword, application/vnd.ms-excel, application/vnd-ms-powerpoint,
                                      text/plain, application/pdf, image/*"
                                            >
                                        </label>
                                        <p class="mil-text-sm mil-light-soft">حتى 20 ميغابايت</p>
                                    </div>
                                </div>
                                <div class="col-lg-6 mil-mb-30">
                                    <div class="mil-input-frame mil-dark-input mil-mb-30">
                                        <label class="mil-h6 mil-dark"><span>ميزانية المشروع</span></label>
                                        <input type="number" name="budget" placeholder="مثال: 500">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <button type="submit" id="submit" name="submit" class="mil-button mil-border mil-fw"><span>إرسال الآن</span></button>
                                </div>
                            </div>
                            <div id="success" class="alert-success" style="display: none;"><h5>شكرًا، تم إرسال رسالتك بنجاح.</h5></div>
                            <div id="error" class="alert-error" style="display: none;"><h5>حدث خطأ! لم يتم إرسال الرسالة.</h5></div>


                        </form>

                    </div>

                    <div class="col-lg-4 col-xl-3 mil-mb-120">

                        <div class="mil-mb-60">
                            <h5 class="mil-list-title mil-mb-30">دعم العملاء</h5>
                            <p >خبراؤنا جاهزون للإجابة على أسئلتك واستفساراتك.</p>
                            <h6>
                                <a href="mailto:cs@webko.com" style="text-decoration: none; color: inherit;">
                                    <span class="mil-accent">cs</span>@webko.com
                                </a>              <h6 class="mil-mb-15">
                                    <a href="tel:+962781140465" style="text-decoration: none; color: inherit;">
                                        00<span class="mil-accent">962</span>781140465
                                    </a>
                                </h6>
                            </h6>
                        </div>

                        <div class="mil-divider mil-mb-60"></div>

                        <div class="mil-mb-60">
                            <div class="mil-icon-frame mil-icon-frame-md mil-icon-bg mil-mb-30">
                                <img src="img/icons/md/8.svg" alt="icon">
                            </div>
                            <h5 class="mil-list-title mil-mb-30">مساعدة فنية</h5>
                            <p>للاستفسارات التقنية أو الفواتير، يرجى التواصل مع خدمة العملاء.</p>
                            <h6>
                                <a href="mailto:cs@webko.com" style="text-decoration: none; color: inherit;">
                                    <span class="mil-accent">cs</span>@webko.com
                                </a>              <h6 class="mil-mb-15">
                                    <a href="tel:+962781140465" style="text-decoration: none; color: inherit;">
                                        00<span class="mil-accent">962</span>781140465
                                    </a>
                                </h6>
                            </h6>
                        </div>

                        <div class="mil-mb-60">
                            <div class="mil-icon-frame mil-icon-frame-md mil-icon-bg mil-mb-30">
                                <img src="img/icons/md/9.svg" alt="icon">
                            </div>
                            <h5 class="mil-list-title mil-mb-30">مزيد من المعلومات</h5>
                            <p>للاستفسارات التقنية أو الفواتير، يرجى التواصل مع خدمة العملاء.</p>
                            <h6>
                                <a href="mailto:cs@webko.com" style="text-decoration: none; color: inherit;">
                                    <span class="mil-accent">cs</span>@webko.com
                                </a>              <h6 class="mil-mb-15">
                                    <a href="tel:+962781140465" style="text-decoration: none; color: inherit;">
                                        00<span class="mil-accent">962</span>781140465
                                    </a>
                                </h6>
                            </h6>
                        </div>

                        <div class="mil-divider mil-mb-60"></div>

                        <a href="termsconditions" class="mil-link mil-link-sm mil-mb-15"><span>الشروط والأحكام</span><i class="fas fa-arrow-left me-3"></i></a><br>
                        <a href="privacypolicy" class="mil-link mil-link-sm"><span>سياسة الخصوصية</span><i class="fas fa-arrow-left me-3"></i></a>

                    </div>
                </div>
            </div>
        </section>
        <!-- contact end -->

        <!-- map -->
        <div>
            <div class="mil-map-frame">
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.289421122936!2d-74.0577166!3d40.7107384!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c250aee3ee6da7%3A0xe8a316c6c836011f!2sBuddy&#39;s%20JC!5e0!3m2!1sen!2sua!4v1682071433844!5m2!1sen!2sua" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="container"></div>
        </div>
        <!-- map end -->
    <script type="text/javascript">
        function validateAndSend() {
            var form = document.getElementById('contactForm');
            var successDiv = document.getElementById('success');
            var errorDiv = document.getElementById('error');

            if (form.checkValidity()) {
                var formData = new FormData(form);

                fetch('PHPMail/Inquiry.php', { // <-- غيّر المسار حسب مكان الملف
                    method: 'POST',
                    body: formData
                })
                    .then(response => {
                        if (response.ok) {
                            return response.json();
                        }
                        throw new Error('Network response was not ok.');
                    })
                    .then(data => {
                        if (data.success) {
                            successDiv.style.display = 'block';
                            errorDiv.style.display = 'none';
                            successDiv.querySelector("h5").textContent = data.message; // رسالة من السيرفر
                            form.reset();
                        } else {
                            errorDiv.style.display = 'block';
                            successDiv.style.display = 'none';
                            errorDiv.querySelector("h5").textContent = data.message;
                        }
                    })
                    .catch(error => {
                        errorDiv.style.display = 'block';
                        successDiv.style.display = 'none';
                        errorDiv.querySelector("h5").textContent = 'حدث خطأ أثناء الإرسال: ' + error.message;
                        console.error('Fetch error:', error);
                    });
            } else {
                errorDiv.style.display = 'block';
                successDiv.style.display = 'none';
                errorDiv.querySelector("h5").textContent = 'يرجى ملء جميع الحقول المطلوبة بشكل صحيح.';
            }
        }
    </script>



