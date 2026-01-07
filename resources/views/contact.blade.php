@extends('layouts.admin')
@section('title', 'Contact Us')

@section('content')

    <style>
        :root {
            --primary: #e10600;
            --dark: #111;
            --gray: #777;
            --light-bg: #f8f9fb;
            --white: #ffffff;
        }
        .contact-section {
            background: var(--light-bg);
            padding: 100px 60px;
        }
        .contact-container {
            max-width: 1200px;
            margin: auto;
        }
        .contact-header {
            text-align: center;
            margin-bottom: 70px;
        }
        .contact-header h2 {
            font-size: 46px;
            font-weight: 700;
            color: var(--dark);
        }
        .contact-header span {
            color: var(--primary);
        }
        .contact-header p {
            color: var(--gray);
            max-width: 600px;
            margin: 12px auto 0;
            font-size: 17px;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 70px;
            align-items: center;
        }
        .contact-info,
        .contact-form {
            background: var(--white);
            border-radius: 18px;
            padding: 45px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .contact-info h3,
        .contact-form h3 {
            font-size: 28px;
            margin-bottom: 20px;
            color: var(--dark);
        }
        .contact-info p {
            color: var(--gray);
            line-height: 1.7;
            margin-bottom: 30px;
        }
        .info-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 18px;
        }
        .info-item i {
            width: 45px;
            height: 45px;
            background: rgba(225, 6, 0, 0.1);
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .info-link,
        .info-item span {
            color: var(--dark);
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
        }
        .info-link:hover {
            color: var(--primary);
            text-decoration: underline;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-control {
            height: 52px;
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 0 15px;
            font-size: 15px;
        }

        textarea.form-control {
            height: 130px;
            padding-top: 12px;
            resize: none;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: none;
        }
        .submit-btn {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 14px 35px;
            border-radius: 30px;
            font-size: 15px;
            font-weight: 500;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #c70500;
        }

        @media (max-width: 991px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }

            .contact-section {
                padding: 80px 25px;
            }
        }

        /* ================= CONTACT PAGE MOBILE FIX ================= */
        @media (max-width: 768px) {
            .contact-info {
                text-align: left;
            }

            .contact-info h3,
            .contact-info p {
                text-align: center;
            }

            .contact-info .info-item {
                justify-content: flex-start;
                text-align: left;
            }

            .contact-info .info-item i {
                margin-top: 2px;
            }

            .contact-info .info-link,
            .contact-info .info-item span {
                text-align: left;
                display: inline-block;
            }

            .contact-section {
                padding: 70px 20px;
            }

            .contact-header {
                margin-bottom: 40px;
                padding: 0 10px;
            }

            .contact-header h2 {
                font-size: 32px;
                line-height: 1.2;
            }

            .contact-header p {
                font-size: 14px;
                line-height: 1.6;
            }

            .contact-grid {
                gap: 30px;
            }

            .contact-info,
            .contact-form {
                padding: 28px 22px;
                text-align: center;
            }

            .contact-info h3,
            .contact-form h3 {
                font-size: 22px;
                margin-bottom: 16px;
            }

            .contact-info p {
                font-size: 14px;
                margin-bottom: 22px;
            }

            .info-item {
                justify-content: center;
                text-align: left;
            }

            .info-item i {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }

            .info-link,
            .info-item span {
                font-size: 14px;
            }

            .form-group {
                margin-bottom: 14px;
            }

            .form-control {
                height: 48px;
                font-size: 14px;
            }

            textarea.form-control {
                height: 110px;
            }

            .submit-btn {
                width: 100%;
                padding: 14px 0;
                font-size: 14px;
                border-radius: 25px;
            }

            .text-danger {
                font-size: 12px;
                display: block;
                margin-top: 4px;
            }
        }
    </style>

    <section class="mt-5 contact-section">
        <div class="contact-container">

            <div class="contact-header">
                <h2>Get in <span>Touch</span></h2>
                <p>Have a question about our products, orders, or collections? We’re here to help you.</p>
            </div>

            <div class="contact-grid">

                <div class="contact-info">
                    <h3>Contact Information</h3>
                    <p>Reach out to CAPORA for premium fashion support, collaborations, or general inquiries.</p>

                    <div class="info-item">
                        <i class="fa fa-map-marker-alt"></i>
                        <span>Chennai, Tamil Nadu, India</span>
                    </div>

                    <div class="info-item">
                        <i class="fa fa-phone"></i>
                        <a href="tel:+918072989529" class="info-link">
                            +91 80729 89529
                        </a>
                    </div>

                    <div class="info-item">
                        <i class="fa fa-envelope"></i>
                        <a href="mailto:caporaenterprises25@gmail.com" class="info-link">
                            caporaenterprises25@gmail.com
                        </a>
                    </div>

                    <div class="info-item">
                        <i class="fab fa-instagram"></i>
                        <a href="https://www.instagram.com/capora_fashion/" target="_blank" class="info-link">
                            @capora_fashion
                        </a>
                    </div>

                </div>

                <div class="contact-form">
                    <h3>Send Us a Message</h3>

                    <div class="form-group">
                        <input type="text" id="name" name="name" class="form-control" placeholder="Your Name *">
                        <span id="name_error" class="text-danger"></span>
                    </div>

                    <div class="form-group">
                        <input type="email" id="email" name="email" class="form-control"
                            placeholder="Email Address *">
                        <span id="email_error" class="text-danger"></span>
                    </div>

                    <div class="form-group">
                        <input type="number" id="mobile" name="mobile" class="form-control"
                            placeholder="Mobile Number *">
                        <span id="mobile_error" class="text-danger"></span>
                    </div>

                    <div class="form-group">
                        <textarea name="message" id="message" class="form-control" placeholder="Your Message *"></textarea>
                        <span id="message_error" class="text-danger"></span>
                    </div>

                    <button type="button" id="send_message_btn" class="submit-btn">
                        Send Message
                    </button>

                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {

            $("#send_message_btn").click(function() {

                let name = $("#name").val().trim();
                let email = $("#email").val().trim();
                let mobile = $("#mobile").val().trim();
                let message = $("#message").val().trim();

                let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                let mobilePattern = /^[6-9]\d{9}$/;

                $(".text-danger").text("");

                if (name == '') {
                    $("#name_error").text("Please enter your name");
                    $("#name").focus();
                    return false;
                }

                if (email == '') {
                    $("#email_error").text("Please enter your email address");
                    $("#email").focus();
                    return false;
                } else if (!emailPattern.test(email)) {
                    $("#email_error").text("Please enter a valid email address");
                    $("#email").focus();
                    return false;
                }

                if (mobile == '') {
                    $("#mobile_error").text("Please enter your mobile number");
                    $("#mobile").focus();
                    return false;
                } else if (!mobilePattern.test(mobile)) {
                    $("#mobile_error").text("Please enter a valid 10-digit mobile number");
                    $("#mobile").focus();
                    return false;
                }

                if (message == '') {
                    $("#message_error").text("Please enter your message");
                    $("#message").focus();
                    return false;
                }

                $.ajax({
                    url: "{{ route('contact.store') }}",
                    type: "POST",
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        name: name,
                        email: email,
                        mobile: mobile,
                        message: message
                    },
                    beforeSend: function() {
                        $("#send_message_btn").text("Sending...").prop("disabled", true);
                    },
                    success: function(response) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Message Sent!',
                            text: response.message,
                            confirmButtonColor: '#28a745',
                            confirmButtonText: 'Back to Home',
                            showCancelButton: true,
                            cancelButtonText: 'Send Another',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ route('home') }}";
                            }
                        });

                        $("#name, #email, #mobile, #message").val("");
                    },
                    error: function(xhr) {

                        if (xhr.status == 422) {
                            let errors = xhr.responseJSON.errors;
                            if (errors.name) $("#name_error").text(errors.name[0]);
                            if (errors.email) $("#email_error").text(errors.email[0]);
                            if (errors.mobile) $("#mobile_error").text(errors.mobile[0]);
                            if (errors.message) $("#message_error").text(errors.message[0]);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops!',
                                text: 'Something went wrong. Please try again.',
                                confirmButtonColor: '#e10600'
                            });
                        }
                    },
                    complete: function() {
                        $("#send_message_btn").text("Send Message").prop("disabled", false);
                    }
                });


            });

        });
    </script>
@endsection
