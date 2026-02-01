// Select all the campuscollapse elements
const campusCollapses = document.querySelectorAll('.campuscollapse');

// Add a click event listener to each campuscollapse
campusCollapses.forEach((collapse) => {
    collapse.addEventListener('click', () => {
        // Find the mapcollapse within the clicked campuscollapse
        const map = collapse.querySelector('.mapcollapse');
        
        // Get the computed display style
        const computedStyle = window.getComputedStyle(map);

        // Toggle the display style
        if (computedStyle.display === 'none') {
            map.style.display = 'flex'; // Show the map (use 'flex' as per your CSS)
        } else {
            map.style.display = 'none'; // Hide the map
        }

        
    });
});

const backtotopbutton = document.getElementById('backtotop');

backtotopbutton.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});


function showContent(sectionId) {
    // Hide all content sections
    const sections = document.querySelectorAll('.content-section');
    sections.forEach(section => {
        section.classList.remove('active');
    });

    // Show the selected content section
    const activeSection = document.getElementById(sectionId);
    activeSection.classList.add('active');
}

function toggleNavbar() {
    const navbar = document.querySelector('.navbar');
    const hamburger = document.querySelector('.hamburger');
    const employeebutton = document.querySelector('.employeebutton')
    navbar.classList.toggle('open');
    hamburger.classList.toggle('active');
    employeebutton.style.display = 'block';
}
