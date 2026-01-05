@extends('layouts.admin')
@section('title', 'Terms & Conditions')

@section('content')

    <style>
        :root {
            --primary: #e10600;
            --dark: #111;
            --gray: #6b7280;
            --light-bg: #f8f9fb;
            --white: #ffffff;
        }

        .terms-section {
            background: var(--light-bg);
            padding: 120px 60px;
        }

        .terms-container {
            max-width: 1100px;
            margin: auto;
        }

        /* Header */
        .terms-header {
            text-align: center;
            margin-bottom: 70px;
        }

        .terms-header h1 {
            font-size: 46px;
            font-weight: 800;
            color: var(--dark);
        }

        .terms-header span {
            color: var(--primary);
        }

        .terms-header p {
            max-width: 700px;
            margin: 14px auto 0;
            color: var(--gray);
            font-size: 17px;
            line-height: 1.7;
        }

        /* Card */
        .terms-card {
            background: var(--white);
            border-radius: 20px;
            padding: 45px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .terms-item {
            display: flex;
            gap: 20px;
            margin-bottom: 32px;
        }

        .terms-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: rgba(225, 6, 0, .1);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .terms-content h4 {
            font-size: 20px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 6px;
        }

        .terms-content p {
            color: var(--gray);
            line-height: 1.8;
            font-size: 15px;
        }

        /* Contact Box */
        .terms-contact {
            background: linear-gradient(135deg, #111, #000);
            color: #fff;
            border-radius: 20px;
            padding: 40px;
            margin-top: 50px;
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 30px;
            align-items: center;
        }

        .terms-contact h3 {
            font-size: 26px;
            margin-bottom: 10px;
        }

        .terms-contact p {
            color: #ccc;
            font-size: 15px;
        }

        .terms-contact a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
        }

        

        .contact-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .contact-btn {
            padding: 12px 26px;
            border-radius: 30px;
            border: 1px solid var(--primary);
            color: var(--primary);
            text-decoration: none;
            transition: .3s;
            font-size: 14px;
        }

        .contact-btn:hover {
            background: var(--primary);
            color: #fff;
        }

        @media (max-width: 991px) {
            .terms-section {
                padding: 90px 25px;
            }

            .terms-contact {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .contact-actions {
                justify-content: center;
            }
        }
    </style>

    <section class="mt-3 terms-section">
        <div class="terms-container">

            <div class="terms-header">
                <h1>Terms & <span>Conditions</span></h1>
                <p>
                    Welcome to Capora Fashion. By using our website and services,
                    you agree to the following terms and conditions. Please read them carefully.
                </p>
            </div>

            <!-- Content Card -->
            <div class="terms-card">

                <div class="terms-item">
                    <div class="terms-icon"><i class="fa fa-pen-nib"></i></div>
                    <div class="terms-content">
                        <h4>Product Customization</h4>
                        <p>
                            All customized designs are created based on the details you provide.
                            Please review your order carefully before confirming, as we print
                            exactly what you approve.
                        </p>
                    </div>
                </div>

                <div class="terms-item">
                    <div class="terms-icon"><i class="fa fa-credit-card"></i></div>
                    <div class="terms-content">
                        <h4>Orders & Payments</h4>
                        <p>
                            All orders must be paid in full before production begins.
                            We accept secure online payments through trusted gateways.
                        </p>
                    </div>
                </div>

                <div class="terms-item">
                    <div class="terms-icon"><i class="fa fa-truck"></i></div>
                    <div class="terms-content">
                        <h4>Delivery</h4>
                        <p>
                            We aim to deliver your order on time. Delivery times may vary
                            depending on your location and order size.
                        </p>
                    </div>
                </div>

                <div class="terms-item">
                    <div class="terms-icon"><i class="fa fa-rotate-left"></i></div>
                    <div class="terms-content">
                        <h4>Returns & Refunds</h4>
                        <p>
                            As our products are custom-made, returns or refunds are accepted
                            only for damaged or defective items. Please contact us within
                            3 days of delivery for assistance.
                        </p>
                    </div>
                </div>

                <div class="terms-item">
                    <div class="terms-icon"><i class="fa fa-copyright"></i></div>
                    <div class="terms-content">
                        <h4>Design Rights</h4>
                        <p>
                            By uploading your design or logo, you confirm that you own the rights
                            or have permission to use it. Capora Fashion is not responsible
                            for copyright issues.
                        </p>
                    </div>
                </div>

                <div class="terms-item">
                    <div class="terms-icon"><i class="fa fa-tags"></i></div>
                    <div class="terms-content">
                        <h4>Pricing</h4>
                        <p>
                            All prices are listed in Indian Rupees (₹) and may change
                            without prior notice.
                        </p>
                    </div>
                </div>

                <div class="terms-item">
                    <div class="terms-icon"><i class="fa fa-user-shield"></i></div>
                    <div class="terms-content">
                        <h4>Privacy</h4>
                        <p>
                            We respect your privacy and do not share your personal information
                            with third parties except for order and delivery purposes.
                        </p>
                    </div>
                </div>

                <div class="terms-item">
                    <div class="terms-icon"><i class="fa fa-globe"></i></div>
                    <div class="terms-content">
                        <h4>Use of Website</h4>
                        <p>
                            You agree not to misuse our website, copy content, or interfere
                            with our services in any way.
                        </p>
                    </div>
                </div>

                <div class="terms-item">
                    <div class="terms-icon"><i class="fa fa-sync-alt"></i></div>
                    <div class="terms-content">
                        <h4>Changes to Terms</h4>
                        <p>
                            Capora Fashion reserves the right to update or modify these terms
                            at any time without prior notice.
                        </p>
                    </div>
                </div>

            </div>

            <!-- Contact Box -->
            <div class="terms-contact">
                <div>
                    <h3>Need Help?</h3>
                    <p>
                        For any questions regarding these terms, feel free to contact us.
                    </p>
                    <p>
                        📧 <a href="mailto:caporaenterprises25@gmail.com">caporaenterprises25@gmail.com</a><br>
                        📞 <a href="tel:+918072989529">+91 80729 89529</a>
                    </p>
                </div>

                <div class="contact-actions">
                    <a href="{{ route('contact') }}" class="contact-btn">Contact Us</a>
                    <a href="{{ route('home') }}" class="contact-btn">Back to Home</a>
                </div>
            </div>

        </div>
    </section>

@endsection
