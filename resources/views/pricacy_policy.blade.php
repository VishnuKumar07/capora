@extends('layouts.admin')
@section('title', 'Privacy Policy')

@section('content')

<style>
    :root {
        --primary: #e10600;
        --dark: #111;
        --gray: #6b7280;
        --light-bg: #f8f9fb;
        --white: #ffffff;
    }

    .policy-section {
        background: var(--light-bg);
        padding: 120px 60px;
    }

    .policy-container {
        max-width: 1100px;
        margin: auto;
    }

    /* Header */
    .policy-header {
        text-align: center;
        margin-bottom: 70px;
    }

    .policy-header h1 {
        font-size: 46px;
        font-weight: 800;
        color: var(--dark);
    }

    .policy-header span {
        color: var(--primary);
    }

    .policy-header p {
        max-width: 720px;
        margin: 14px auto 0;
        color: var(--gray);
        font-size: 17px;
        line-height: 1.7;
    }

    /* Card */
    .policy-card {
        background: var(--white);
        border-radius: 20px;
        padding: 45px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.08);
    }

    .policy-item {
        display: flex;
        gap: 20px;
        margin-bottom: 32px;
    }

    .policy-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: rgba(225,6,0,.1);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .policy-content h4 {
        font-size: 20px;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 6px;
    }

    .policy-content p {
        color: var(--gray);
        line-height: 1.8;
        font-size: 15px;
    }

    .policy-content ul {
        margin-top: 10px;
        padding-left: 18px;
    }

    .policy-content ul li {
        margin-bottom: 6px;
        color: var(--gray);
        font-size: 15px;
    }

    /* Contact Box */
    .policy-contact {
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

    .policy-contact h3 {
        font-size: 26px;
        margin-bottom: 10px;
    }

    .policy-contact p {
        color: #ccc;
        font-size: 15px;
    }

    .policy-contact a {
        color: #fff;
        text-decoration: none;
        font-weight: 500;
    }

    .policy-contact a:hover {
        color: var(--primary);
    }

    .policy-actions {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .policy-btn {
        padding: 12px 26px;
        border-radius: 30px;
        border: 1px solid var(--primary);
        color: var(--primary);
        text-decoration: none;
        transition: .3s;
        font-size: 14px;
    }

    .policy-btn:hover {
        background: var(--primary);
        color: #fff;
    }

    @media (max-width: 991px) {
        .policy-section {
            padding: 90px 25px;
        }

        .policy-contact {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .policy-actions {
            justify-content: center;
        }
    }
</style>

<section class="mt-3 policy-section">
    <div class="policy-container">

        <!-- Header -->
        <div class="policy-header">
            <h1>Privacy <span>Policy</span></h1>
            <p>
                At Capora Fashion, we care about your privacy and are committed to protecting
                your personal information. This policy explains how we collect, use,
                and safeguard your data.
            </p>
        </div>

        <!-- Policy Content -->
        <div class="policy-card">

            <div class="policy-item">
                <div class="policy-icon"><i class="fa fa-database"></i></div>
                <div class="policy-content">
                    <h4>Information We Collect</h4>
                    <p>We may collect the following types of information:</p>
                    <ul>
                        <li>Personal details such as name, email, phone number, and shipping address</li>
                        <li>Payment details (processed securely via trusted payment gateways)</li>
                        <li>Website usage data like pages visited, time spent, and device type</li>
                    </ul>
                </div>
            </div>

            <div class="policy-item">
                <div class="policy-icon"><i class="fa fa-cogs"></i></div>
                <div class="policy-content">
                    <h4>How We Use Your Information</h4>
                    <ul>
                        <li>Process and deliver your orders accurately</li>
                        <li>Send order confirmations and customer service updates</li>
                        <li>Improve our website, services, and user experience</li>
                        <li>Share offers or promotions (only if you subscribe)</li>
                    </ul>
                </div>
            </div>

            <div class="policy-item">
                <div class="policy-icon"><i class="fa fa-shield-alt"></i></div>
                <div class="policy-content">
                    <h4>Data Protection</h4>
                    <p>
                        Your information is stored securely and used only for the purposes
                        stated above. We never sell or rent your personal data to third parties,
                        except trusted partners involved in order fulfillment.
                    </p>
                </div>
            </div>

            <div class="policy-item">
                <div class="policy-icon"><i class="fa fa-cookie-bite"></i></div>
                <div class="policy-content">
                    <h4>Cookies</h4>
                    <p>
                        We may use cookies to enhance your browsing experience and understand
                        how visitors interact with our website. You can disable cookies at
                        any time through your browser settings.
                    </p>
                </div>
            </div>

            <div class="policy-item">
                <div class="policy-icon"><i class="fa fa-plug"></i></div>
                <div class="policy-content">
                    <h4>Third-Party Services</h4>
                    <p>
                        We use trusted third-party services such as payment gateways and
                        analytics tools. These providers follow strict security standards
                        to keep your data safe.
                    </p>
                </div>
            </div>

            <div class="policy-item">
                <div class="policy-icon"><i class="fa fa-user-check"></i></div>
                <div class="policy-content">
                    <h4>Your Rights</h4>
                    <p>
                        You have the right to access, correct, or delete your personal data.
                        You may also unsubscribe from our communications at any time.
                    </p>
                </div>
            </div>

            <div class="policy-item">
                <div class="policy-icon"><i class="fa fa-sync-alt"></i></div>
                <div class="policy-content">
                    <h4>Policy Updates</h4>
                    <p>
                        Capora Fashion may update this privacy policy from time to time.
                        Any changes will be posted on this page with an updated date.
                    </p>
                </div>
            </div>

        </div>

        <!-- Contact Box -->
        <div class="policy-contact">
            <div>
                <h3>Have Questions?</h3>
                <p>
                    If you have any questions about this Privacy Policy or how we handle
                    your data, feel free to contact us.
                </p>
                <p>
                    📧 <a href="mailto:caporaenterprises25@gmail.com">caporaenterprises25@gmail.com</a><br>
                    📞 <a href="tel:+918072989529">+91 80729 89529</a>
                </p>
            </div>

            <div class="policy-actions">
                <a href="{{ route('contact') }}" class="policy-btn">Contact Us</a>
                <a href="{{ route('home') }}" class="policy-btn">Back to Home</a>
            </div>
        </div>

    </div>
</section>

@endsection
