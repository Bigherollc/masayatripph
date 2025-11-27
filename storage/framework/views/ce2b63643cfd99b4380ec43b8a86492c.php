  
  <script>
      document.addEventListener("DOMContentLoaded", () => {
          const input = document.getElementById("destination");
          const hotelList = document.getElementById("hotel-list");
          const items = document.querySelectorAll(".list-item");

          // Show the list when input is focused
          if (input) {
              input.addEventListener("focus", () => {
                  hotelList.classList.remove("d-none", "animate__fadeOut");
                  hotelList.classList.add("animate__fadeIn");
              });
          }

          // Hide the list when clicking outside
          document.addEventListener("click", (e) => {
              if (!hotelList.contains(e.target) && e.target !== input) {
                  hotelList.classList.remove("animate__fadeIn");
                  hotelList.classList.add("animate__fadeOut");
                  setTimeout(() => hotelList.classList.add("d-none"), 300);
              }
          });

          // Filter the list based on input
          if (input) {
              input.addEventListener("input", () => {
                  const query = input.value.toLowerCase();

                  let hasVisibleItems = false;

                  items.forEach((item) => {
                      const searchData = item.getAttribute("data-search");
                      if (searchData.includes(query)) {
                          item.style.display = "block"; // Show the matching item
                          hasVisibleItems = true;
                      } else {
                          item.style.display = "none"; // Hide the non-matching item
                      }
                  });

                  // If no items match, hide the entire list
                  if (hasVisibleItems) {
                      hotelList.classList.remove("d-none");
                  } else {
                      hotelList.classList.add("d-none");
                  }
              });
          }

          // Populate the input with the selected hotel name
          items.forEach((item) => {
              item.addEventListener("click", () => {
                  const hotelName = item.getAttribute("data-hotel");
                  input.value = hotelName;

                  // Hide the list after selection
                  hotelList.classList.remove("animate__fadeIn");
                  hotelList.classList.add("animate__fadeOut");
                  setTimeout(() => hotelList.classList.add("d-none"), 300);
              });
          });
      });
  </script>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/components/searchScript.blade.php ENDPATH**/ ?>