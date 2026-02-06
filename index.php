<?php include 'header.php'; ?>
<img src="assets/images/landscape.jpg" alt="Long Image" class="long-img">

<!-- Hero Section -->
<section class="hero">
    <div class ="jojo">
    <h1>We are more than just a cooperative in the Philippines</h1>
    <p>NOVADECI has a proud legacy as a trusted partner of its members in their journey toward growth and financial empowerment. </p> 
    <p>From its humble beginnings in 1976, NOVADECI has evolved into one of the leading and most trusted cooperatives in the country—committed to serving communities, uplifting lives, and fostering the true spirit of cooperation for 50 years. </p>
</div>
<div class ="siwa">
    <div class ="member">
        <h2>Membership as of june 2025:</h2>
        <p>49,034 </p>
        <p>Regular Members</p>
</div>
    <div class ="events">
        <h2>Upcoming Event</h2>
        <div class="vertical-calendar">
        <div class="month" id="calendar-month"></div>
        <div class="date" id="calendar-date"></div>
        <div class="year" id="calendar-year"></div>
    </div>
        <a href="calendar.php">See Events</a>
    </div>
</section>

<script src="function/calendar.js"></script>

<!-- Mem section -->
    <section class ="Mem">
        <div class ="contents1">
        <h1> Be a CO-OWNER Today!</h1>
        <h2> Together, We Grow. Together, We Prosper.</h2>
        <p> At NOVADECI, being a member means more than just saving or borrowing — it means owning a share of a cooperative built by the people, for the people. When you join NOVADECI, you’re not just opening an account — you’re becoming a co-owner of one of the most trusted and progressive cooperatives in the country.</p>
        <p> As a co-owner, your voice matters. You have the right to participate in decision-making, vote for leaders, and enjoy dividends from the cooperative’s success. Every peso you invest helps strengthen the community, support fellow members, and fund initiatives that uplift Filipino lives.</p>
        <a href="membership.php" class ="btn-mem">BE A MEMBER!</a>
    </div>
        <img src="assets/images/side.png" alt="Side Image" class="side-img">
    </section>

<!-- financial section -->
<section class = "financial-section">
    <div class="financial-header">
        <h1>
            <span class="highlight">Financial achievement</span>
        </h1>
        <p class="subtitle">
            <span class="join">Join</span> us as we continue our journey to success.
        </p>
    </div>


    <div class="financial-stats">
        <div class="stat">
            <img src="icons/assets.png" alt="assets">
            <h2>₱3.85 B</h2>
            <p>TOTAL ASSETS</p>
        </div>

        <div class="divider"></div>
        <div class="stat">
            <img src="icons/loan.png" alt="loan">
            <h2>₱1.399 B</h2>
            <p>LOAN RECEIVABLES</p>
        </div>

        <div class="divider"></div>
        <div class="stat">
            <img src="icons/deposit.png" alt="deposit">
            <h2>₱1.295 B</h2>
            <p>DEPOSITS</p>
        </div>

        <div class="divider"></div>
        <div class="stat">
            <img src="icons/equity.png" alt="equity">
            <h2>₱1.945 B</h2>
            <p>EQUITY</p>
        </div>

    </div>

     <a href="reports.php" class="report">VIEW REPORTS</a>

</section>
<!-- Service Page-->
<section class="services-section">
    <h2>Explore our Services</h2>
    <div class="services-buttons">

        <a href="OnlinePayments.php" class="service-btn">
            <img src="icons/Service Setion 4/online-payment.png" alt="Online Payments">
            <span>ONLINE PAYMENTS PROCESS</span>
</a>

        <div class="service-btn">
            <img src="icons/Service Setion 4/deposit.png" alt="Deposits">
            <span>DEPOSITS</span>
        </div>

        <a href="loans.php" class="service-btn">
            <img src="icons/Service Setion 4/loans.png" alt="Loans">
            <span>LOANS</span>
</a>

        <a href="membership.php" class="service-btn">
            <img src="icons/Service Setion 4/membership.png" alt="Membership">
            <span>MEMBERSHIP</span>
</a>

        <div class="service-btn">
            <img src="icons/Service Setion 4/investments.png" alt="Investments">
            <span>INVESTMENTS</span>
        </div>

        <div class="service-btn">
            <img src="icons/Service Setion 4/nmsb-nhcp.png" alt="NMSB & NHCP">
            <span>NMSB & NHCP</span>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
