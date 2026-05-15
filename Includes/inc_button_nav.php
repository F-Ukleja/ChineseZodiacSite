<?php
if (file_exists("inc_banner_display.php")) {
    include("inc_banner_display.php");
} elseif (file_exists("Includes/inc_banner_display.php")) {
    include("Includes/inc_banner_display.php");
}

if (isset($banner_array) && isset($banner_index)) {
    $image = $banner_array[$banner_index];
} else {
    $image = "Images/banner1.jpg";
}
?>

<style>
    .nav-button-img {
        border: 0;
        margin: 5px;
        transition: all 0.3s ease;
    }

    .nav-button-img:hover {
        filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.8));
        transform: scale(1.05);
    }
</style>

<div style="text-align: center; margin-bottom: 15px;">
    <img src="<?php echo $image; ?>"
        alt="Banner Ad"
        title="Banner Ad"
        style="border: 0; max-width: 125px; height: auto;" />
</div>

<a href="index.php?page=home_page"><img src="Images/HomePage.jpg" alt="Home Page" title="Home Page" class="nav-button-img" /></a>

<a href="index.php?page=site_layout"><img src="Images/SiteLayout.jpg" alt="Site Layout" title="Site Layout" class="nav-button-img" /></a>

<a href="index.php?page=control_structures"><img src="Images/ControlStructures.jpg" alt="Control Structures" title="Control Structures" class="nav-button-img" /></a>

<a href="index.php?page=string_functions"><img src="Images/StringFunctions.jpg" alt="String Functions" title="String Functions" class="nav-button-img" /></a>

<a href="index.php?page=web_forms"><img src="Images/WebForms.jpg" alt="Web Forms" title="Web Forms" class="nav-button-img" /></a>

<a href="index.php?page=midterm_assessment"><img src="Images/MidtermAssessment.jpg" alt="Midterm Assessment" title="Midterm Assessment" class="nav-button-img" /></a>

<a href="index.php?page=state_information"><img src="Images/StateInformation.jpg" alt="State Information" title="State Information" class="nav-button-img" /></a>

<a href="index.php?page=user_templates"><img src="Images/UserTemplates.jpg" alt="User Templates" title="User Templates" class="nav-button-img" /></a>

<a href="index.php?page=final_project"><img src="Images/FinalProject.jpg" alt="Final Project" title="Final Project" class="nav-button-img" /></a>