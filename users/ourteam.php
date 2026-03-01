<?php include_once('partials-front/menu.php'); ?>

<style>
.wrapper-ourteam {
    width: 100%;
    height: 120vh;
 


}

/*article*/
#group-description {
    width: 90%;
    max-width: 1200px;
    margin: auto;
    text-align: center;
    padding: 1px;
    color: #37220f;
    font-weight: normal;
    font-family: 'Glacial', sans-serif;
}

.group p {
    font-size: 20px;
    text-align: center;
}

.groupname {
    margin-top: 0;
    text-align: center;
    color: #37220f;
    font-weight: bold;
    font-family: 'Glacial', sans-serif;
    font-size: 37px;
}

a {
    text-decoration: none;
}

.rectangle {
    position: relative;
    width: 100%;
    height: 100vh;
    background-color: #dbc1ac;
    margin: 10px auto;
    border-radius: 30px;
    box-shadow: 6px 6px 3px #ad9888, -6px -6px 3px #ffead0;
    overflow: hidden;
    transition: transform 0.3s ease, background-color 0.3s ease, filter 0.3s ease;
    justify-content: center;
    align-items: center;
    text-align: center;
}

.rectangle:hover {
    transform: scale(1.05);
    box-shadow: 15px 15px 20px rgba(0, 0, 0, 0.3);
    filter: none;
}



.profilepic {
    position: absolute;
    width: 235px;
    height: 235px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid #37220f;
    top: 150px;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 1;
    box-shadow: 0px 0px 20px black;
}

.top-rectangle {
    position: absolute;
    width: 100%;
    height: 135px;
    background-color: #37220f;
    z-index: 0;

}

.wave {
    position: absolute;
    top: 10px;
    left: 0;
    width: 100%;
    height: 320px;
    z-index: 0;
}

.name {
    padding-top: 300px;
    font-size: 35px;
    color: #37220f;
    margin: 0;
    font-family: "League Spartan", sans-serif;
}

.job-position {
    position: relative;
    padding-top: 15px;
    font-size: 25px;
    color: #37220f;
    margin: 0;
    font-family: 'Glacial', sans-serif;
    font-weight: normal;
    width: auto;
}

.job-description {
    position: relative;
    padding-top: 20px;
    padding-bottom: 20px;
    margin-left: 12%;
    margin-right: 12%;
    font-size: 26px;
    color: #37220f;
    width: 100%;
    line-height: 1.5;
    font-family: 'Glacial', sans-serif;
}

.contact-item {
    position: relative;
    display: flex;
    height: 100%;
    width: 100%;
}

.socmed {
    position: absolute;
    width: 10px;
    height: 10px;
    margin-top: 10px;
    padding-top: 100px;
}

.icon {
    box-shadow: 6px 6px 0px #bca694,
        -6px -6px 0px #fadcc4;
    overflow: hidden;
    width: 40px;
    height: 43px;
    transition: transform 0.3s ease, filter 0.3s ease;
}

.icon:hover {
    transform: scale(1.2);
    filter: brightness(1.3);
    transform: scaleX(1.4);
}

/* Add a custom grid for team members */
.team-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
    margin-top: 32px;
    height: 75vh;

}

.team-member {
    flex: 1 1 300px;
    max-width: 430px;
    min-width: 260px;
    
}

/* Responsive: stack on small screens */
@media (max-width: 900px) {
    .team-grid {
        flex-direction: column;
        align-items: center;
        gap: 24px;
    }

    .team-member {
        max-width: 95vw;
    }
}

@media (min-width: 1200px) {
    #group-description {
        font-size: 37px;
        width: 1000px;
    }
}

@media (max-width: 1228px) {
    .top-rectangle {
        height: 155px;
    }

    .profilepic {
        height: 200px;
        width: 200px;
    }

    #group-description {
        font-size: 20px;
    }

    .name {
        font-size: 35px;
        padding-top: 270px;
    }

    .job-position {
        font-size: 25px;
        padding-top: 15px;
    }

    .job-description {
        font-size: 26px;
        margin-left: 12%;
        margin-right: 12%;
        width: auto;
    }

    .socmed {
        padding-top: 500px;
    }

    .icon {
        height: 50px;
        width: 48px;
    }

}

@media (max-width: 768px) {
    .rectangle {
        margin: 15px auto;
        padding-bottom: 20px;
    }

    .top-rectangle {
        height: 135px;
    }

    .profilepic {
        height: 200px;
        width: 200px;
        top: 130px;
    }

    #group-description {
        font-size: 20px;
    }

    .name {
        font-size: 35px;
        padding-top: 270px;
    }

    .job-position {
        font-size: 20px;
        padding-top: 10px;
    }

    .job-description {
        font-size: 20px;
        margin-left: 10%;
        margin-right: 10%;
        width: auto;
        height: 310px;

    }

    .socmed {
        padding-top: 140px;
    }

    .icon {
        height: 40px;
        width: 38px;
    }

}

@media (max-width: 580px) {
    .col-12 {
        padding-left: 15%;
        padding-right: 15%;
    }

    .socmed {
        padding-top: 80px;
    }

    .profilepic {
        top: 130px;
    }

}
</style>


<section class="main-content">
    <div class="wrapper-ourteam">
        <div class="group">
            <h1 class="groupname">F4</h1>
            <p>
                Our group is dedicated to excellence and innovation, uniting diverse skills to lead projects creatively.
                Through teamwork and collaboration, we achieve our goals while fostering each other’s growth.
            </p>
        </div>

        <div class="team-grid">
            <!-- Kenneth -->
            <div class="team-member">
                <a href="#">
                    <div class="rectangle">
                        <div class="top-rectangle"></div>
                        <img class="profilepic" src="./OURTEAM-MEDIA/member-picture/kenneth.jpg" alt="Kenneth">
                        <svg class="wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="#37220f" fill-opacity="1"
                                d="M0,64L17.1,96C34.3,128,69,192,103,229.3C137.1,267,171,277,206,250.7C240,224,274,160,309,133.3C342.9,107,377,117,411,144C445.7,171,480,213,514,234.7C548.6,256,583,256,617,250.7C651.4,245,686,235,720,192C754.3,149,789,75,823,69.3C857.1,64,891,128,926,138.7C960,149,994,107,1029,112C1062.9,117,1097,171,1131,165.3C1165.7,160,1200,96,1234,64C1268.6,32,1303,32,1337,48C1371.4,64,1406,96,1423,112L1440,128L1440,0L1422.9,0C1405.7,0,1371,0,1337,0C1302.9,0,1269,0,1234,0C1200,0,1166,0,1131,0C1097.1,0,1063,0,1029,0C994.3,0,960,0,926,0C891.4,0,857,0,823,0C788.6,0,754,0,720,0C685.7,0,651,0,617,0C582.9,0,549,0,514,0C480,0,446,0,411,0C377.1,0,343,0,309,0C274.3,0,240,0,206,0C171.4,0,137,0,103,0C68.6,0,34,0,17,0L0,0Z">
                            </path>
                        </svg>
                        <div>
                            <h3 class="name">"Kenneth Galletes"</h3>
                            <h4 class="job-position">LEADER/PROGRAMMER</h4>
                        </div>
                        <div class="contact-item">
                            <div class="socmed">
                                <a href="https://www.facebook.com/kennethbrian.galletes.56?mibextid=ZbWKwL"><img
                                        class="icon" src="./OURTEAM-MEDIA/media-logo/Facebook app icon.jfif"
                                        alt="fb icon"></a>
                                <a href="https://www.instagram.com/_kggss?igsh=bWdwd3Z2aW9icW1m"><img class="icon"
                                        src="./OURTEAM-MEDIA/media-logo/Instagram app icon.jfif" alt="ig icon"></a>
                                <a href="X-account.html"><img class="icon"
                                        src="./OURTEAM-MEDIA/media-logo/X app icon.jfif" alt="x icon"></a>
                                <a href="mailto:kygalletes@ccc.edu.ph"><img class="icon"
                                        src="./OURTEAM-MEDIA/media-logo/Gmail app icon.jfif" alt="gmail icon"></a>
                            </div>
                            <article class="job-description" style="font-size: large;">
                                The person in charge of the entire project.
                                They guide the team, make decisions, set deadlines, and ensure everything is on track.
                                The leader coordinates between team members and ensures smooth communication and task
                                delegation.
                            </article>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Casey -->
            <div class="team-member">
                <a href="#">
                    <div class="rectangle">
                        <div class="top-rectangle"></div>
                        <img class="profilepic" src="./OURTEAM-MEDIA/member-picture/marielle.jpg" alt="Casey">
                        <svg class="wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="#37220f" fill-opacity="1"
                                d="M0,64L17.1,96C34.3,128,69,192,103,229.3C137.1,267,171,277,206,250.7C240,224,274,160,309,133.3C342.9,107,377,117,411,144C445.7,171,480,213,514,234.7C548.6,256,583,256,617,250.7C651.4,245,686,235,720,192C754.3,149,789,75,823,69.3C857.1,64,891,128,926,138.7C960,149,994,107,1029,112C1062.9,117,1097,171,1131,165.3C1165.7,160,1200,96,1234,64C1268.6,32,1303,32,1337,48C1371.4,64,1406,96,1423,112L1440,128L1440,0L1422.9,0C1405.7,0,1371,0,1337,0C1302.9,0,1269,0,1234,0C1200,0,1166,0,1131,0C1097.1,0,1063,0,1029,0C994.3,0,960,0,926,0C891.4,0,857,0,823,0C788.6,0,754,0,720,0C685.7,0,651,0,617,0C582.9,0,549,0,514,0C480,0,446,0,411,0C377.1,0,343,0,309,0C274.3,0,240,0,206,0C171.4,0,137,0,103,0C68.6,0,34,0,17,0L0,0Z">
                            </path>
                        </svg>
                        <h3 class="name short">"Marielle Feguro"</h3>
                        <h4 class="job-position">UI DESIGNER</h4>
                        <div class="contact-item">
                            <div class="socmed">
                                <a href="https://www.facebook.com/spncsy?mibextid=ZbWKwL"><img class="icon"
                                        src="./OURTEAM-MEDIA/media-logo/Facebook app icon.jfif" alt="fb icon"></a>
                                <a href="https://www.instagram.com/allyah.casey?igsh=MTMzNzV2dnE0cTlkNA=="><img
                                        class="icon" src="./OURTEAM-MEDIA/media-logo/Instagram app icon.jfif"
                                        alt="ig icon"></a>
                                <a href="X-account.html"><img class="icon"
                                        src="./OURTEAM-MEDIA/media-logo/X app icon.jfif" alt="x icon"></a>
                                <a href="mailto:acespino@ccc.edu.ph"><img class="icon"
                                        src="./OURTEAM-MEDIA/media-logo/Gmail app icon.jfif" alt="gmail icon"></a>
                            </div>
                            <article class="job-description" style="font-size: large;">
                                Handles the visual aspect of the website.
                                The designer creates layouts, selects colors, fonts, and images, and ensures the site
                                looks appealing and user-friendly.
                                They focus on making the website easy to navigate and visually coherent.
                            </article>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Marron -->
            <div class="team-member">
                <a href="#">
                    <div class="rectangle">
                        <div class="top-rectangle"></div>
                        <img class="profilepic" src="./OURTEAM-MEDIA/member-picture/marronformal2 (1).jpg" alt="Marron">
                        <svg class="wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="#37220f" fill-opacity="1"
                                d="M0,64L17.1,96C34.3,128,69,192,103,229.3C137.1,267,171,277,206,250.7C240,224,274,160,309,133.3C342.9,107,377,117,411,144C445.7,171,480,213,514,234.7C548.6,256,583,256,617,250.7C651.4,245,686,235,720,192C754.3,149,789,75,823,69.3C857.1,64,891,128,926,138.7C960,149,994,107,1029,112C1062.9,117,1097,171,1131,165.3C1165.7,160,1200,96,1234,64C1268.6,32,1303,32,1337,48C1371.4,64,1406,96,1423,112L1440,128L1440,0L1422.9,0C1405.7,0,1371,0,1337,0C1302.9,0,1269,0,1234,0C1200,0,1166,0,1131,0C1097.1,0,1063,0,1029,0C994.3,0,960,0,926,0C891.4,0,857,0,823,0C788.6,0,754,0,720,0C685.7,0,651,0,617,0C582.9,0,549,0,514,0C480,0,446,0,411,0C377.1,0,343,0,309,0C274.3,0,240,0,206,0C171.4,0,137,0,103,0C68.6,0,34,0,17,0L0,0Z">
                            </path>
                        </svg>
                        <h3 class="name">"Marron Benjamin"</h3>
                        <h4 class="job-position">UI DESIGNER</h4>
                        <div class="contact-item">
                            <div class="socmed">
                                <a href="https://www.facebook.com/profile.php?id=100009171507624&mibextid=ZbWKwL"><img
                                        class="icon" src="./OURTEAM-MEDIA/media-logo/Facebook app icon.jfif"
                                        alt="fb icon"></a>
                                <a href="https://www.instagram.com/marron_jms?igsh=MXNoNWkycTh0NjRocQ=="><img
                                        class="icon" src="./OURTEAM-MEDIA/media-logo/Instagram app icon.jfif"
                                        alt="ig icon"></a>
                                <a href="X-account.html"><img class="icon"
                                        src="./OURTEAM-MEDIA/media-logo/X app icon.jfif" alt="x icon"></a>
                                <a href="mailto:mdbenjamin@ccc.edu.ph"><img class="icon"
                                        src="./OURTEAM-MEDIA/media-logo/Gmail app icon.jfif" alt="gmail icon"></a>
                            </div>
                            <article class="job-description" style="font-size: large;">
                                Handles the visual aspect of the website.
                                The designer creates layouts, selects colors, fonts, and images, and ensures the site
                                looks appealing and user-friendly.
                                They focus on making the website easy to navigate and visually coherent.
                            </article>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Raven -->
            <div class="team-member">
                <a href="#">
                    <div class="rectangle">
                        <div class="top-rectangle"></div>
                        <img class="profilepic" src="./OURTEAM-MEDIA/member-picture/1x1 pic ni raven.jpg" alt="Raven">
                        <svg class="wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="#37220f" fill-opacity="1"
                                d="M0,64L17.1,96C34.3,128,69,192,103,229.3C137.1,267,171,277,206,250.7C240,224,274,160,309,133.3C342.9,107,377,117,411,144C445.7,171,480,213,514,234.7C548.6,256,583,256,617,250.7C651.4,245,686,235,720,192C754.3,149,789,75,823,69.3C857.1,64,891,128,926,138.7C960,149,994,107,1029,112C1062.9,117,1097,171,1131,165.3C1165.7,160,1200,96,1234,64C1268.6,32,1303,32,1337,48C1371.4,64,1406,96,1423,112L1440,128L1440,0L1422.9,0C1405.7,0,1371,0,1337,0C1302.9,0,1269,0,1234,0C1200,0,1166,0,1131,0C1097.1,0,1063,0,1029,0C994.3,0,960,0,926,0C891.4,0,857,0,823,0C788.6,0,754,0,720,0C685.7,0,651,0,617,0C582.9,0,549,0,514,0C480,0,446,0,411,0C377.1,0,343,0,309,0C274.3,0,240,0,206,0C171.4,0,137,0,103,0C68.6,0,34,0,17,0L0,0Z">
                            </path>
                        </svg>
                        <h3 class="name short">"Raven Bandola"</h3>
                        <h4 class="job-position">WRITER/BAD GIRL</h4>
                        <div class="contact-item">
                            <div class="socmed">
                                <a href="https://www.facebook.com/usher.raven.15?mibextid=ZbWKwL"><img class="icon fb"
                                        src="./OURTEAM-MEDIA/media-logo/Facebook app icon.jfif"></a>
                                <a href="https://www.instagram.com/raev.ve?igsh=MWJ4ZjMzZjdqZGMzYg=="><img
                                        class="icon ig" src="./OURTEAM-MEDIA/media-logo/Instagram app icon.jfif"
                                        alt="ig icon"></a>
                                <a href="X-account.html"><img class="icon x"
                                        src="./OURTEAM-MEDIA/media-logo/X app icon.jfif" alt="x icon"></a>
                                <a href="mailto:rpbandola@ccc.edu.ph"><img class="icon email"
                                        src="./OURTEAM-MEDIA/media-logo/Gmail app icon.jfif" alt="gmail icon"></a>
                            </div>
                            <article class="job-description" style="font-size: large;">
                                Responsible for creating the text content on the website.
                                This includes writing articles, product descriptions, and other website information.
                                The writer also ensures that the content aligns with the project goals and is engaging
                                for visitors.
                            </article>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>