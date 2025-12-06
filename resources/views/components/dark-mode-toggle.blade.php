@props(['align' => 'right', 'width' => '48'])

<div class="relative inline-flex">
    <button 
        x-data
        @click="
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('darkMode', document.documentElement.classList.contains('dark') ? 'true' : 'false');
        "
        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150"
        title="Toggle Dark Mode">
        <svg class="h-5 w-5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <!-- Sun icon -->
            <path class="sun-icon block dark:hidden" d="M12 18C8.68629 18 6 15.3137 6 12C6 8.68629 8.68629 6 12 6C15.3137 6 18 8.68629 18 12C18 15.3137 15.3137 18 12 18ZM12 16C14.2091 16 16 14.2091 16 12C16 9.79086 14.2091 8 12 8C9.79086 8 8 9.79086 8 12C8 14.2091 9.79086 16 12 16ZM11 1H13V4H11V1ZM11 20H13V23H11V20ZM3.51472 4.92893L4.92893 3.51472L7.05025 5.63604L5.63604 7.05025L3.51472 4.92893ZM16.9497 18.364L18.364 16.9497L20.4853 19.0711L19.0711 20.4853L16.9497 18.364ZM19.0711 3.51472L20.4853 4.92893L18.364 7.05025L16.9497 5.63604L19.0711 3.51472ZM5.63604 16.9497L7.05025 18.364L4.92893 20.4853L3.51472 19.0711L5.63604 16.9497ZM23 11V13H20V11H23ZM4 11V13H1V11H4Z"/>
            <!-- Moon icon -->
            <path class="moon-icon hidden dark:block" d="M10 7C7.73858 7 6 8.73858 6 11C6 13.2614 7.73858 15 10 15C12.2614 15 14 13.2614 14 11C14 8.73858 12.2614 7 10 7ZM2 12C2 6.47715 6.47715 2 12 2C13.5829 2 15.104 2.23761 16.5528 2.70026C15.954 3.56501 15.6157 4.63547 15.6157 5.8C15.6157 8.73944 17.8159 11.2 20.5 11.2C21.0706 11.2 21.6228 11.1304 22.1496 10.9964C22.3625 11.3016 22.5 11.6406 22.5 12C22.5 17.5228 17.5228 22.5 12 22.5C6.47715 22.5 2 17.5228 2 12Z"/>
        </svg>
    </button>
</div>

<script>
    // Set dark mode on page load
    document.addEventListener('DOMContentLoaded', function() {
        const darkMode = localStorage.getItem('darkMode') === 'true';
        if (darkMode) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    });
</script>
