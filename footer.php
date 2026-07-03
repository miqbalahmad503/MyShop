<?php
// footer.php
?>
<footer class="modern-footer">
    <!-- Top curved decoration -->
    <div class="footer-wave"></div>
    
    <div class="container footer-container">
        <div class="row g-4">
            
            <!-- About Company -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand">
                    <span class="footer-logo-icon">🛍️</span>
                    <h4 class="footer-heading">MyShop</h4>
                </div>
                <p class="footer-about">
                    Your one-stop shop for quality products at the best prices.
                    Fast delivery and excellent customer service across Pakistan.
                </p>
                <div class="footer-social">
                    <a href="https://www.facebook.com" target="_blank" class="social-icon fb" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com" target="_blank" class="social-icon ig" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="https://www.twitter.com" target="_blank" class="social-icon tw" title="Twitter"><i class="bi bi-twitter-x"></i></a>
                    <a href="https://wa.me/923001234567" target="_blank" class="social-icon wa" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-title">Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="index.php"><i class="bi bi-chevron-right"></i> Home</a></li>
                    <li><a href="products.php"><i class="bi bi-chevron-right"></i> Products</a></li>
                    <li><a href="cart.php"><i class="bi bi-chevron-right"></i> Cart</a></li>
                    <li><a href="login.php"><i class="bi bi-chevron-right"></i> Login</a></li>
                    <li><a href="signup.php"><i class="bi bi-chevron-right"></i> Sign Up</a></li>
                </ul>
            </div>

            <!-- Customer Service -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-title">Customer Service</h5>
                <ul class="footer-links">
    <li><a href="user/my_orders.php"><i class="bi bi-chevron-right"></i> My Orders</a></li>
    <li><a href="user/profile.php"><i class="bi bi-chevron-right"></i> My Account</a></li>
    <li><a href="refund_policy.php"><i class="bi bi-chevron-right"></i> Refund Policy</a></li>
    <li><a href="faq_page.php"><i class="bi bi-chevron-right"></i> FAQ</a></li>
    <li><a href="terms_conditions.php"><i class="bi bi-chevron-right"></i> Terms & Conditions</a></li>
</ul>
            </div>

            <!-- Contact & Newsletter -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-title">Contact Info</h5>
                <ul class="footer-contact">
                    <li><i class="bi bi-geo-alt-fill"></i> Lahore, Pakistan</li>
                    <li><i class="bi bi-telephone-fill"></i> +92 300 1234567</li>
                    <li><i class="bi bi-envelope-fill"></i> support@myshop.com</li>
                    <li><i class="bi bi-clock-fill"></i> 24/7 Hours</li>
                </ul>
                <div class="footer-newsletter mt-3">
                    <small class="text-white-50">Subscribe for deals & updates</small>
                    <form class="d-flex mt-1" onsubmit="event.preventDefault(); alert('Thank you for subscribing!')">
                        <input type="email" class="form-control form-control-sm rounded-pill" placeholder="Your email" required>
                        <button type="submit" class="btn btn-sm btn-warning rounded-pill ms-2 px-3">Subscribe</button>
                    </form>
                </div>
            </div>

        </div>

        <!-- Bottom Bar -->
        <div class="footer-bottom mt-4 pt-3">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 small">&copy; <?php echo date('Y'); ?> <strong>MyShop</strong>. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0 small">
    <a href="terms_conditions.php" class="text-white-50 me-2">Terms of Service</a> |
    <a href="refund_policy.php" class="text-white-50 ms-2 me-2">Refund Policy</a> |
    <a href="faq_page.php" class="text-white-50 ms-2">FAQ</a>
</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap Icons (if not already included) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- All Styles: Footer + Chatbot Combined -->
<style>
    /* ========== MODERN FOOTER CSS ========== */
    .modern-footer {
        background: #1e293b;
        color: #cbd5e1;
        position: relative;
        margin-top: 0;
        padding-top: 3rem;
    }
    .footer-wave {
        height: 50px;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 100'%3E%3Cpath fill='%234f46e5' d='M0,50 C240,0 480,100 720,50 C960,0 1200,100 1440,50 L1440,0 L0,0 Z'%3E%3C/path%3E%3C/svg%3E") repeat-x;
        background-size: cover;
        margin-bottom: -10px;
    }
    .footer-container {
        position: relative;
        z-index: 1;
    }
    .footer-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 15px; }
    .footer-logo-icon {
        font-size: 2.2rem;
        background: linear-gradient(135deg, #4f46e5, #a855f7);
        width: 50px; height: 50px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(79,70,229,0.3);
    }
    .footer-heading { color: #f1f5f9; font-weight: 800; font-size: 1.8rem; margin-bottom: 0; letter-spacing: -0.5px; }
    .footer-about { color: #94a3b8; font-size: 0.95rem; line-height: 1.6; margin-bottom: 20px; }
    .footer-social { display: flex; gap: 12px; }
    .social-icon {
        width: 42px; height: 42px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 50%; font-size: 1.2rem; color: #fff;
        background: rgba(255,255,255,0.08); transition: all 0.3s ease; text-decoration: none;
    }
    .social-icon.fb:hover { background: #1877f2; transform: translateY(-3px); }
    .social-icon.ig:hover { background: #e1306c; transform: translateY(-3px); }
    .social-icon.tw:hover { background: #1da1f2; transform: translateY(-3px); }
    .social-icon.wa:hover { background: #25d366; transform: translateY(-3px); }

    .footer-title {
        color: #f8fafc; font-weight: 700; font-size: 1.15rem;
        margin-bottom: 1.2rem; position: relative; padding-bottom: 8px;
    }
    .footer-title::after {
        content: ''; position: absolute; left: 0; bottom: 0;
        width: 40px; height: 3px; background: #4f46e5; border-radius: 2px;
    }
    .footer-links { list-style: none; padding: 0; margin: 0; }
    .footer-links li { margin-bottom: 0.7rem; }
    .footer-links a {
        color: #94a3b8; text-decoration: none; font-size: 0.9rem;
        transition: all 0.3s; display: flex; align-items: center; gap: 6px;
    }
    .footer-links a i { font-size: 0.75rem; opacity: 0.7; }
    .footer-links a:hover { color: #fff; padding-left: 3px; }
    .footer-contact { list-style: none; padding: 0; margin: 0; }
    .footer-contact li {
        color: #94a3b8; font-size: 0.9rem; margin-bottom: 0.8rem;
        display: flex; align-items: center; gap: 10px;
    }
    .footer-contact li i { color: #4f46e5; font-size: 1rem; }
    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.1); font-size: 0.85rem;
    }
    .footer-bottom a:hover { color: #ffffff !important; }
    .footer-newsletter .form-control {
        background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: #fff;
    }
    .footer-newsletter .form-control::placeholder { color: #aaa; }
    .footer-newsletter .btn-warning { background: #f59e0b; border: none; font-weight: 600; }

    /* ========== CHATBOT WIDGET CSS (FIXED) ========== */
    .chatbot-widget {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        font-family: 'Poppins', sans-serif;
    }
    .chatbot-btn {
        width: 60px;
        height: 60px;
        background: #4f46e5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(79,70,229,0.4);
        transition: transform 0.3s;
        color: white;
    }
    .chatbot-btn:hover { transform: scale(1.1); }
    .chatbot-box {
        display: none;
        position: absolute;
        bottom: 75px;
        right: 0;
        width: 350px;
        height: 450px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        flex-direction: column;
        overflow: hidden;
    }
    .chatbot-header {
        background: #4f46e5;
        color: white;
        padding: 15px;
        font-weight: bold;
        text-align: center;
    }
    .chatbot-messages {
        flex: 1;
        overflow-y: auto;
        padding: 15px;
        background: #f8fafc;
    }
    .chatbot-input-area {
        display: flex;
        border-top: 1px solid #e5e7eb;
        padding: 10px;
        background: white;
    }
    .chatbot-input-area input {
        flex: 1;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 8px 15px;
        outline: none;
    }
    .chatbot-input-area button {
        background: #4f46e5;
        color: white;
        border: none;
        border-radius: 20px;
        padding: 8px 18px;
        margin-left: 8px;
        cursor: pointer;
        font-weight: 600;
    }
    .user-msg { text-align: right; margin: 8px 0; }
    .bot-msg { text-align: left; margin: 8px 0; }
    .user-msg span {
        background: #4f46e5;
        color: white;
        padding: 8px 12px;
        border-radius: 15px 15px 0 15px;
        display: inline-block;
        max-width: 80%;
        font-size: 0.9rem;
    }
    .bot-msg span {
        background: #e5e7eb;
        color: #1f2937;
        padding: 8px 12px;
        border-radius: 15px 15px 15px 0;
        display: inline-block;
        max-width: 80%;
        font-size: 0.9rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .footer-title::after { width: 30px; }
        .footer-about { font-size: 0.85rem; }
    }
</style>

<!-- Chatbot HTML -->
<div class="chatbot-widget">
    <div class="chatbot-btn" onclick="toggleChat()" title="Chat with us">💬</div>
    <div class="chatbot-box" id="chatbox">
        <div class="chatbot-header"> MyShop Assistant</div>
        <div class="chatbot-messages" id="chatMessages">
            <div class="bot-msg"><span>Hello!  How can I help you? Ask about <b>orders, shipping, payment, returns</b>.</span></div>
        </div>
        <div class="chatbot-input-area">
            <input type="text" id="userInput" placeholder="Type a question..." onkeypress="if(event.key=='Enter') sendMessage()">
            <button onclick="sendMessage()">Send</button>
        </div>
    </div>
</div>

<script>
let isOpen = false;
function toggleChat() {
    isOpen = !isOpen;
    document.getElementById('chatbox').style.display = isOpen ? 'flex' : 'none';
}
async function sendMessage() {
    const input = document.getElementById('userInput');
    const msg = input.value.trim();
    if(!msg) return;
    const messages = document.getElementById('chatMessages');
    messages.innerHTML += `<div class="user-msg"><span>${escapeHtml(msg)}</span></div>`;
    input.value = '';
    messages.scrollTop = messages.scrollHeight;
    const typingId = 'typing_' + Date.now();
    messages.innerHTML += `<div class="bot-msg" id="${typingId}"><span>Typing...</span></div>`;
    messages.scrollTop = messages.scrollHeight;
    try {
        const res = await fetch('faq_bot.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({message: msg})
        });
        const data = await res.json();
        const typingEl = document.getElementById(typingId);
        if(typingEl) typingEl.remove();
        messages.innerHTML += `<div class="bot-msg"><span>${escapeHtml(data.reply)}</span></div>`;
    } catch(e) {
        const typingEl = document.getElementById(typingId);
        if(typingEl) typingEl.remove();
        messages.innerHTML += `<div class="bot-msg"><span>Sorry, something went wrong. Please try again.</span></div>`;
    }
    messages.scrollTop = messages.scrollHeight;
}
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

</body>
</html>