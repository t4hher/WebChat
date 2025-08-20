const form = document.querySelector(".typing-area");
const input = form.querySelector(".input-field");
const sendBtn = form.querySelector("button");
const chatBox = document.querySelector(".chat-box");

// function to scroll to the end of the chat
function scrollToBottom() {
    chatBox.scrollTop = chatBox.scrollHeight;
}

// stop sign in form from submiting
form.onsubmit = (e) => {
    e.preventDefault();
};

// send message
sendBtn.onclick = () => {

    // send formdata to insert_chat.php to complete the sending messages operation
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "php/insert_chat.php", true);
    let formData = new FormData(form);
    xhr.send(formData);

    // when the request is done (message is sent)
    xhr.onload = () => {
        if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
            input.value = ""; // empty the field after sending the message
            scrollToBottom(); // scroll to the end of the chat
        }
    };
};

var firstLoad=true;

// get messages every 500ms
setInterval(() => {

    // send formdata to get_chat.php to complete the display messages operation
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "php/get_chat.php", true);
    let formData = new FormData(form);
    xhr.send(formData);

    // when the request is done (chat is displayed)
    xhr.onload = () => {
        if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
            chatBox.innerHTML = xhr.response;
            if(firstLoad){scrollToBottom();firstLoad=false;} // scroll down just in the first load
        }
    };
}, 500);
