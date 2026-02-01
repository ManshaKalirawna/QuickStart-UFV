// script.js
document.querySelectorAll('.collapsible').forEach(button => {
    button.addEventListener('click', () => {
      const content = button.nextElementSibling;
  
      // Close all other collapsibles
      document.querySelectorAll('.collapsible').forEach(otherButton => {
        if (otherButton !== button) {
          otherButton.classList.remove('active');
          otherButton.nextElementSibling.style.display = 'none';
        }
      });
  
      // Toggle the current collapsible
      button.classList.toggle('active');
      if (content.style.display === 'block') {
        content.style.display = 'none';
      } else {
        content.style.display = 'block';
      }
    });
  });
  
  document.querySelectorAll('.collapsible').forEach(button => {
    button.addEventListener('click', () => {
        const content = button.nextElementSibling;

        // Toggle expanded class
        content.classList.toggle('expanded');

        // Adjust the button icon
        if (content.classList.contains('expanded')) {
            button.innerHTML = button.innerHTML.replace("↓", "↑");
        } else {
            button.innerHTML = button.innerHTML.replace("↑", "↓");
        }
    });
});
