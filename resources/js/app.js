import './bootstrap';


function sendHeartbeat() {

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    );

    if (!csrfToken) {
        return;
    }

    fetch('/user/online', {
        method: 'POST',

        headers: {
            'X-CSRF-TOKEN': csrfToken.content,
            'Accept': 'application/json'
        }

    }).catch(error => console.error(error));
}

if (document.querySelector('meta[name="csrf-token"]')) {

    sendHeartbeat();

    setInterval(sendHeartbeat, 30000);

}