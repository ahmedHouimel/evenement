
document.getElementById('eventForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch('add_event.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            alert('Event added successfully!');
            location.reload(); // recharge pour afficher nouveau tableau events
        } else {
            alert('Error adding event');
        }
    });
});
