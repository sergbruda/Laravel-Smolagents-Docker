document.querySelectorAll('textarea[name="content"]').forEach(function(textarea) {
    let btn = document.createElement('button');
    btn.textContent = '🎤 Голосовой ввод';
    btn.className = 'bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition mb-2';
    btn.type = 'button';
    btn.onclick = function() {
        const recognition = new webkitSpeechRecognition();
        recognition.lang = 'ru-RU';
        recognition.continuous = true;
        recognition.interimResults = true;
        recognition.onresult = (event) => {
            textarea.value += event.results[0][0].transcript + ' ';
        };
        recognition.onerror = (event) => {
            alert('Ошибка: ' + event.error);
        };
        recognition.start();
    };
    textarea.parentNode.insertBefore(btn, textarea.nextSibling);
});
