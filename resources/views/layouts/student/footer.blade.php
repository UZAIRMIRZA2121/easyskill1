<footer class="footer-starter">
    <div class="container footer-section">
        <div class="row footer-flex">
            <div class="footer-col col-lg-4 col-md-6 col-sm-12">
                <a href="index.html">
                    <img src="{{ asset('assets/images/skillsider_logo.png') }}" alt="Logo" class="main-logo">
                </a>
                <p class="footer-text">Skillsider brings the learner community of all age groups under one roof to
                    learn, implement, and grow with the digital skills of the future, that help you stand
                    out from the crowd.</p>
                <div class="footer-brands-div">
                    <a href="https://www.facebook.com/profile.php?id=100090331326574&mibextid=JRoKGi" taget="blank"><i
                            class="fa-brands fa-facebook footer-brands-icon"></i></a>

                    <a href=""><i
                            class="fa-brands fa-twitter footer-brands-icon  footer-brands-icon-active"></i></a>

                    <a href="https://instagram.com/skillsider.pk?igshid=MzRlODBiNWFlZA=="><i
                            class="fa-brands fa-instagram footer-brands-icon" taget="blank"></i></a>
                    <a href="https://youtube.com/@skillsider?si=nM-5D5gj-xnFpa5J" taget="blank"><i
                            class="fa-brands fa-youtube footer-brands-icon footer-brands-icon-active"></i></a>

                    <a href="https://www.tiktok.com/@amir_jafry?_t=8mmPKu3rrsO&_r=1" taget="blank"><i
                            class="fa-brands fa-tiktok footer-brands-icon footer-brands-icon-active"></i></a>

                </div>
            </div>
            <div class="footer-col col-lg-3 col-md-6 col-sm-12">
                <ul>
                    <strong>Quick Links</strong>
                    <li><a href="">FAQ's</a></li>
                    <li><a href="">Disclaimer</a></li>
                    <li><a href=""> Privacy Policy</a></li>
                    <li><a href=""> Refund Policy</a></li>
                    <li><a href=""> Affiliate Policy</a></li>
                    <li><a href=""> Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="footer-col  col-lg-2 col-md-6 col-sm-12">
                <ul>
                    <strong>Company</strong>
                    <li><a href="{{ route('blog') }}">Blog</a> </li>
                    <li><a href="{{ route('about.us') }}">About</a></li>
                    <li><a href="{{ route('contact.us') }}">Contact</a></li>
                    <li><a href="{{ route('student.review') }}">Reviews</a></li>
                    <li><a href="{{ route('Legal.proofs') }}">Legal Proofs</a></li>


                </ul>
            </div>
            <div class="footer-col  col-lg-3 col-md-6 col-sm-12">
                <ul>
                    <strong>Address</strong>
                    <div class="footer-address">
                        <div class="d-flex gap-2 ">
                            <span><i class="fa-solid fa-location-dot"></i></span>
                            <p class="footer-text ">
                              Sadiq Plaza, 1st Floor
                                Near Boys' Degree College, Main Bazaar, Bhagtanwala, Sargodha, Punjab, Pakistan</p>
                        </div>
                        <div class="d-flex gap-2 ">
                            <span><i class="fa-solid fa-envelope"></i></span>
                            <span href="" class="footer-text ">contactskillsider@gmail.com</span>
                        </div>
                        <div class="d-flex gap-2 ">
                            <span><i class="fa-brands fa-whatsapp"></i></span>
                            <span class="footer-text">Whatsapp:
                                +92{{ ltrim(App\Models\User::where('role', '1')->first()->phone, '0') }}</span>

                        </div>
                    </div>
                </ul>
            </div>
        </div>
        <div>
            <p class="text-center">© 2025 SkillSider. All Rights Reserved.</p>
        </div>
    </div>
</footer>
