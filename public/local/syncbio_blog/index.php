<?php
require('../../config.php');

require_login();

$context = context_system::instance();

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/syncbio_blog/index.php'));
$PAGE->set_title('SyncBio Academy Blog');
$PAGE->set_heading('SyncBio Academy Blog');

$PAGE->requires->css('/local/syncbio_blog/styles.css');

echo $OUTPUT->header();
?>

<div class="sb-blog-container">

    <h1>All News and Articles</h1>

    <p class="sb-subtitle">
        Explore expert articles on Bioinformatics, Artificial Intelligence,
        Data Science, Python Programming, IELTS, Career Planning, and
        Study Abroad guidance.
    </p>

    <div class="sb-blog-grid">

        <!-- Blog 1 -->
        <div class="sb-blog-card">
            <div class="sb-blog-image">
                <img src="https://static.wixstatic.com/media/95eec7_e157dc3bd9764110a1d2a1051599a09c~mv2.png/v1/fill/w_454,h_341,fp_0.50_0.50,q_95,enc_avif,quality_auto/95eec7_e157dc3bd9764110a1d2a1051599a09c~mv2.webp" alt="SOP Tips - What Every Life Science Student Gets Wrong (And How to Fix It)">
            </div>
            <div class="sb-blog-content">
                
                <h2>SOP Tips – What Every Life Science Student Gets Wrong (And How to Fix It)</h2>
                <p>
                    Learn the five biggest mistakes students make while writing
                    their Statement of Purpose and practical tips to make your
                    application stand out.
                </p>
                <div class="sb-meta">
                    👤 SyncBio Academy
                    <span>•</span>
                    📅 Jul 29, 2025
                    <span>•</span>
                    ⏱ 2 min read
                </div>
                <a href="sop-tips.php" class="sb-btn">Read More →</a>
            </div>
        </div>

        <!-- Blog 2 -->
        <div class="sb-blog-card">
            <div class="sb-blog-image">
                <img src="https://static.wixstatic.com/media/95eec7_bc39fdb4a26046f4bedd2ac5aea468b4~mv2.png/v1/fill/w_454,h_341,fp_0.50_0.50,q_95,enc_avif,quality_auto/95eec7_bc39fdb4a26046f4bedd2ac5aea468b4~mv2.webp" alt="Top 5 Mistakes Students Make in IELTS (And How to Avoid Them)">
            </div>
            <div class="sb-blog-content">
                
                <h2>Top 5 Mistakes Students Make in IELTS (And How to Avoid Them)</h2>
                <p>
                    Discover the most common IELTS mistakes and simple
                    strategies that can help you achieve a higher band score.
                </p>
                <div class="sb-meta">
                    👤 SyncBio Academy
                    <span>•</span>
                    📅 Jul 29, 2025
                    <span>•</span>
                    ⏱ 3 min read
                </div>
                <a href="ielts-mistakes.php" class="sb-btn">Read More →</a>
            </div>
        </div>

        <!-- Blog 3 -->
        <div class="sb-blog-card">
            <div class="sb-blog-image">
                <img src="https://static.wixstatic.com/media/95eec7_30946df692c1479ba938d36645ad86e5~mv2.png/v1/fill/w_454,h_341,fp_0.50_0.50,q_95,enc_avif,quality_auto/95eec7_30946df692c1479ba938d36645ad86e5~mv2.webp" alt="IELTS: Your Ticket to Studying Science in Europe (Don’t Miss the Train!)">
            </div>
            <div class="sb-blog-content">
                
                <h2>IELTS: Your Ticket to Studying Science in Europe</h2>
                <p>
                    Understand why IELTS is more than just an English exam
                    and how it can help you pursue higher education in Europe.
                </p>
                <div class="sb-meta">
                    👤 SyncBio Academy
                    <span>•</span>
                    📅 Jul 29, 2025
                    <span>•</span>
                    ⏱ 2 min read
                </div>
                <a href="ielts-europe.php" class="sb-btn">Read More →</a>
            </div>
        </div>

        <!-- Blog 4 -->
        <div class="sb-blog-card">
            <div class="sb-blog-image">
                <img src="https://static.wixstatic.com/media/95eec7_298df313d74347648fce4093c661624b~mv2.png/v1/fill/w_454,h_341,fp_0.50_0.50,q_95,enc_avif,quality_auto/95eec7_298df313d74347648fce4093c661624b~mv2.webp" alt="Top 5 Life Science Courses in Europe with High Job Demand">
            </div>
            <div class="sb-blog-content">
                
                <h2>Top 5 Life Science Courses in Europe with High Job Demand</h2>
                <p>
                    Explore the most in-demand Life Science Master's programs
                    and exciting career opportunities after graduation.
                </p>
                <div class="sb-meta">
                    👤 SyncBio Academy
                    <span>•</span>
                    📅 Jul 29, 2025
                    <span>•</span>
                    ⏱ 2 min read
                </div>
                <a href="life-science-courses.php"class="sb-btn">Read More →</a>
            </div>
        </div>

        <!-- Blog 5 -->
        <div class="sb-blog-card">
            <div class="sb-blog-image">
                <img src="https://static.wixstatic.com/media/95eec7_b7c3f4cf6cda42708d0d6f8b10db8c6a~mv2.png/v1/fill/w_454,h_341,fp_0.50_0.50,q_95,enc_avif,quality_auto/95eec7_b7c3f4cf6cda42708d0d6f8b10db8c6a~mv2.webp" alt="The Importance of Career Planning in Today’s World">
            </div>
            <div class="sb-blog-content">
                
                <h2>The Importance of Career Planning in Today's World</h2>
                <p>
                    Discover why planning your career early helps you make
                    better educational decisions and achieve long-term success.
                </p>
                <div class="sb-meta">
                    👤 SyncBio Academy
                    <span>•</span>
                    📅 Jul 29, 2025
                    <span>•</span>
                    ⏱ 2 min read
                </div>
                <a href="career-planning.php" class="sb-btn">Read More →</a>
            </div>
        </div>

        <!-- Blog 6 -->
        <div class="sb-blog-card">
            <div class="sb-blog-image">
                <img src="https://static.wixstatic.com/media/95eec7_4a241594f5f64493bb6e1dcee4d9cf7f~mv2.png/v1/fill/w_454,h_341,fp_0.50_0.50,q_95,enc_avif,quality_auto/95eec7_4a241594f5f64493bb6e1dcee4d9cf7f~mv2.webp" alt="What No One Tells You About Choosing the Right Master’s in Science">
            </div>
            <div class="sb-blog-content">
                
                <h2>What No One Tells You About Choosing the Right Master's in Science</h2>
                <p>
                    Choosing the right Master's programme isn't just about rankings.
                    Learn how to match your interests, career goals, and university
                    strengths before making your decision.
                </p>
                <div class="sb-meta">
                    👤 SyncBio Academy
                    <span>•</span>
                    📅 Jul 29, 2025
                    <span>•</span>
                    ⏱ 3 min read
                </div>
                <a href="choosing-masters.php" class="sb-btn">Read More →</a>
            </div>
        </div>

        <!-- Blog 7 -->
        <div class="sb-blog-card">
            <div class="sb-blog-image">
                <img src="https://static.wixstatic.com/media/95eec7_98b9d633814c4001b1ddd1974175cb97~mv2.png/v1/fill/w_454,h_341,fp_0.50_0.50,q_95,enc_avif,quality_auto/95eec7_98b9d633814c4001b1ddd1974175cb97~mv2.webp" alt="I Almost Gave Up on My Dream to Study Abroad — But Then This Happened">
            </div>
            <div class="sb-blog-content">
                
                <h2>I Almost Gave Up on My Dream to Study Abroad — But Then This Happened</h2>
                <p>
                    A real story about overcoming self-doubt, building confidence,
                    and finding the right guidance to pursue higher education abroad.
                </p>
                <div class="sb-meta">
                    👤 SyncBio Academy
                    <span>•</span>
                    📅 Jul 29, 2025
                    <span>•</span>
                    ⏱ 2 min read
                </div>
                <a href="dream-study-abroad.php" class="sb-btn">Read More →</a>
            </div>
        </div>

        <!-- Blog 8 -->
        <div class="sb-blog-card">
            <div class="sb-blog-image">
                <img src="https://static.wixstatic.com/media/95eec7_63e8cdb252634939aa45fce4e205c439~mv2.png/v1/fill/w_454,h_341,fp_0.50_0.50,q_95,enc_avif,quality_auto/95eec7_63e8cdb252634939aa45fce4e205c439~mv2.webp" alt="I Planned My Master’s 1 Year in Advance – And It Changed Everything">
            </div>
            <div class="sb-blog-content">
                
                <h2>I Planned My Master's 1 Year in Advance – And It Changed Everything</h2>
                <p>
                    “I didn’t have perfect grades. I wasn’t from a top college. I didn’t even know where to start. But I had one thing: Time. And I used it...
                </p>
                <div class="sb-meta">
                    👤 SyncBio Academy
                    <span>•</span>
                    📅 Jul 29, 2025
                    <span>•</span>
                    ⏱ 2 min read
                </div>
                <a href="masters-planning.php" class="sb-btn">Read More →</a>
            </div>
        </div>

        <!-- Blog 9 -->
        <div class="sb-blog-card">
            <div class="sb-blog-image">
                <img src="https://static.wixstatic.com/media/95eec7_e3959afbfd554383a45757b35443e6db~mv2.png/v1/fill/w_454,h_341,fp_0.50_0.50,q_95,enc_avif,quality_auto/95eec7_e3959afbfd554383a45757b35443e6db~mv2.webp" alt="Maximize University Admissions Success with SyncBio Academy">
            </div>
            <div class="sb-blog-content">
                
                <h2>Maximize University Admissions Success with SyncBio Academy</h2>
                <p>
                    Getting into your dream university can feel like a daunting task. With so many applicants vying for limited spots, it is essential to...
                </p>
                <div class="sb-meta">
                    👤 SyncBio Academy
                    <span>•</span>
                    📅 Jul 18, 2025
                    <span>•</span>
                    ⏱ 5 min read
                </div>
                <a href="admissions-success.php" class="sb-btn">Read More →</a>
            </div>
        </div>

        <!-- Blog 10 -->
        <div class="sb-blog-card">
            <div class="sb-blog-image">
                <img src="https://static.wixstatic.com/media/95eec7_74472311b60f4ea9aa5b9f9ca0372b6c~mv2.png/v1/fill/w_454,h_341,fp_0.50_0.50,q_95,enc_avif,quality_auto/95eec7_74472311b60f4ea9aa5b9f9ca0372b6c~mv2.webp" alt="Expert Career Guidance and IELTS Prep: SyncBio Academy Services">
            </div>
            <div class="sb-blog-content">
                
                <h2>Expert Career Guidance and IELTS Preparation with SyncBio Academy</h2>
                <p>
                    From IELTS preparation to university admissions, discover how
                    personalized mentoring helps students achieve their study abroad goals.
                </p>
                <div class="sb-meta">
                    👤 SyncBio Academy
                    <span>•</span>
                    📅 Jul 18, 2025
                    <span>•</span>
                    ⏱ 4 min read
                </div>
                <a href="career-guidance.php" class="sb-btn">Read More →</a>
            </div>
        </div>

        <!-- Blog 11 -->
        <div class="sb-blog-card">
            <div class="sb-blog-image">
                <img src="https://static.wixstatic.com/media/95eec7_13a16857db7e42c1b42a15af0e03eb6a~mv2.png/v1/fill/w_454,h_341,fp_0.50_0.50,q_95,enc_avif,quality_auto/95eec7_13a16857db7e42c1b42a15af0e03eb6a~mv2.webp" alt="Boost Your Bioinformatics Skills with SyncBio Academy Training">
            </div>
            <div class="sb-blog-content">
                
                <h2>Boost Your Bioinformatics Skills with SyncBio Academy Training</h2>
                <p>
                    Explore practical bioinformatics training, hands-on projects,
                    and industry-relevant skills designed for life science students.
                </p>
                <div class="sb-meta">
                    👤 SyncBio Academy
                    <span>•</span>
                    📅 Jul 18, 2025
                    <span>•</span>
                    ⏱ 4 min read
                </div>
                <a href="bioinformatics-training.php" class="sb-btn">Read More →</a>
            </div>
        </div>

    </div>
</div>

<?php
echo $OUTPUT->footer();
?>
