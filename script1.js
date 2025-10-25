
    // Handle link clicks and show corresponding sections
    const navTabs = document.querySelectorAll('.nav-tab');
    
    const sections = document.querySelectorAll('.content-section');

    
    //  o showSection function
function showSection(sectionId) {
    // Hide all sections
    const sections = document.querySelectorAll('.content-section');
    sections.forEach(section => {
        section.classList.remove('active');
    });
    
    // Show the selected section
    const targetSection = document.getElementById(sectionId);
    if (targetSection) {
        targetSection.classList.add('active');
    }
    
    
    const navTabs = document.querySelectorAll('.nav-tab');
    navTabs.forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Add active class to clicked button (using event)
    event.target.closest('.nav-tab').classList.add('active');
}

// Scroll to created sessions if redirected there
window.addEventListener('DOMContentLoaded', function() {
    if (window.location.hash === '#created-sessions') {
        setTimeout(function() {
            const element = document.getElementById('created-sessions');
            if (element) {
                element.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }, 100);
    }
});
