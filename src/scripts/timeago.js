// utility for displaying relative time in English
// Always declares a global function so legacy code can still call it

function timeAgoEnglish(dateString) {
    if (!dateString) {
        return '';
    }

    const date = new Date(dateString);
    if (isNaN(date.getTime())) {
        // invalid date
        return '';
    }

    const now = new Date();
    const seconds = Math.floor((now - date) / 1000);

    if (seconds < 60) {
        return seconds <= 1 ? 'just now' : `${seconds} seconds ago`;
    }

    const minutes = Math.floor(seconds / 60);
    if (minutes < 60) {
        return minutes === 1 ? '1 minute ago' : `${minutes} minutes ago`;
    }

    const hours = Math.floor(minutes / 60);
    if (hours < 24) {
        return hours === 1 ? '1 hour ago' : `${hours} hours ago`;
    }

    const days = Math.floor(hours / 24);
    if (days < 7) {
        return days === 1 ? '1 day ago' : `${days} days ago`;
    }

    if (days < 365) {
        return date.toLocaleDateString('en-US', { day: 'numeric', month: 'long' });
    }

    return date.toLocaleDateString('en-US', { day: 'numeric', month: 'long', year: 'numeric' });
}

// make sure the function is available globally
window.timeAgoEnglish = timeAgoEnglish;
