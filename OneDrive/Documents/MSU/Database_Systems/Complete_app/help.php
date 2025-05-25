<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FAQ - Aloe Naturals</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
      color: #2e7d32;
    }

    header {
      background-color: #ffffff;
      padding: 20px;
      text-align: center;
      color: green;
    }

    h1 {
      margin: 0;
    }

    .faq-section {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      padding: 30px;
    }

    .faq-container {
      flex: 1;
      min-width: 300px;
      margin-right: 20px;
    }

    .support-container {
      flex: 1;
      min-width: 300px;
      background: #e8f5e9;
      padding: 30px;
      border-left: 5px solid #66bb6a;
      border-radius: 5px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
      height: fit-content;
    }

    .faq-item {
      background: #e8f5e9;
      border-left: 5px solid #66bb6a;
      margin-bottom: 15px;
      border-radius: 5px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
      overflow: hidden;
    }

    .faq-question {
      padding: 15px 20px;
      cursor: pointer;
      font-weight: bold;
      color: #388e3c;
    }

    .faq-answer {
      padding: 0 20px 15px 20px;
      display: none;
      color: #4e944f;
    }

    .faq-item.active .faq-answer {
      display: block;
    }

    .support-container h2 {
      margin-top: 0;
      color: #388e3c;
    }

    .support-info {
      font-size: 1.1em;
      line-height: 1.6;
      color: #4e944f;
    }

    footer {
      text-align: center;
      background-color: #ffffff;
      padding: 20px;
      color: green;
      margin-top: 40px;
    }

    .go_back {
      display: block;
      text-align: center;
      padding: 25px;
      color: green;
      margin-top: 40px;
      font-weight: bold;
      text-decoration: none;
    }

    .go_back:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<header>
  <h1>Frequently Asked Questions</h1>
  <p>Your aloe vera queries answered 🌿</p>
</header>
<hr>

<div class="faq-section">
  <div class="faq-container">
    <?php
    $faqs = [
      "What is Aloe Naturals?" => "Aloe Naturals is an e-commerce store offering premium aloe vera-based skincare and wellness products.",
      "Are your products organic?" => "Yes! We use 100% organically grown aloe vera and natural ingredients.",
      "Do you ship internationally?" => "We currently ship within the U.S. and Canada. International shipping is coming soon.",
      "How long does delivery take?" => "Standard shipping takes 3-5 business days. Expedited options are available.",
      "Is there a return policy?" => "Yes, we offer a 30-day return policy on all products.",
      "Are your products cruelty-free?" => "Absolutely. Aloe Naturals is 100% cruelty-free and committed to ethical practices.",
    ];

    foreach ($faqs as $question => $answer) {
      echo '
        <div class="faq-item">
          <div class="faq-question">' . htmlspecialchars($question) . '</div>
          <div class="faq-answer">' . htmlspecialchars($answer) . '</div>
        </div>';
    }
    ?>
  </div>

  <div class="support-container">
    <h2>Need More Help?</h2>
    <div class="support-info">
      <p><strong>Email:</strong> support@aloenaturals.com</p>
      <p><strong>Phone:</strong> +1 (800) 555-0000</p>
      <p><strong>Hours:</strong> Mon–Fri, 9AM–6PM EST</p>
    </div>
  </div>
</div>

<a href="https://cyan.csam.montclair.edu/~dandus3/Done/product_page.php" class="go_back">Ready To Browse?</a>

<script>
  document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', () => {
      question.parentElement.classList.toggle('active');
    });
  });
</script>

<?php include "footer.php"; ?>
</body>
</html>
