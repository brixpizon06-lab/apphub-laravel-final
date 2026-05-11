document.addEventListener("DOMContentLoaded", () => {
    const modal = document.querySelector("[data-compose-modal]");
    const openCompose = document.querySelector("[data-open-compose]");
    const closeCompose = document.querySelector("[data-close-compose]");

    if (modal && openCompose && closeCompose) {
        openCompose.addEventListener("click", () => modal.classList.add("active"));
        closeCompose.addEventListener("click", () => modal.classList.remove("active"));
        modal.addEventListener("click", (event) => {
            if (event.target === modal) {
                modal.classList.remove("active");
            }
        });
    }

    document.querySelectorAll(".mail-item").forEach((item) => {
        item.addEventListener("click", () => {
            document.querySelectorAll(".mail-item").forEach((mail) => mail.classList.remove("active"));
            item.classList.add("active");

            document.getElementById("previewTitle").textContent = item.dataset.title;
            document.getElementById("previewMeta").textContent = item.dataset.meta;
            document.getElementById("previewBody").textContent = item.dataset.body;
        });
    });

    const search = document.querySelector("[data-mail-search]");
    if (search) {
        search.addEventListener("input", () => {
            const keyword = search.value.toLowerCase();
            document.querySelectorAll(".mail-item").forEach((item) => {
                item.hidden = !item.textContent.toLowerCase().includes(keyword);
            });
        });
    }

    const otpInput = document.querySelector(".otp-input");
    if (otpInput) {
        otpInput.addEventListener("input", () => {
            otpInput.value = otpInput.value.replace(/[^0-9]/g, "").slice(0, 6);
        });
    }

    const chatForm = document.querySelector("[data-chat-form]");
    const chatWindow = document.getElementById("chatWindow");
    const chatInput = document.getElementById("chatInput");

    document.querySelectorAll("[data-prompt]").forEach((button) => {
        button.addEventListener("click", () => {
            chatInput.value = button.dataset.prompt;
            chatForm.requestSubmit();
        });
    });

    if (chatForm && chatWindow && chatInput) {
        chatForm.addEventListener("submit", async (event) => {
            event.preventDefault();

            const message = chatInput.value.trim();
            if (!message) {
                return;
            }

            appendMessage(message, "user");
            chatInput.value = "";
            const typing = appendMessage("Typing...", "bot");

            try {
                const response = await fetch("/chatbot/reply", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector("meta[name='csrf-token']").content,
                    },
                    body: JSON.stringify({ message }),
                });

                const data = await response.json();
                typing.remove();
                appendMessage(data.reply || "I can help with App Hub tools and navigation.", "bot");
            } catch (error) {
                typing.remove();
                appendMessage("I could not reply right now. Please try again.", "bot");
            }
        });
    }

    function appendMessage(text, sender) {
        const wrapper = document.createElement("div");
        wrapper.className = `chat-message ${sender}`;
        wrapper.innerHTML = `
            <div class="avatar">${sender === "user" ? "YOU" : "AI"}</div>
            <div class="bubble"></div>
        `;
        wrapper.querySelector(".bubble").textContent = text;
        chatWindow.appendChild(wrapper);
        chatWindow.scrollTop = chatWindow.scrollHeight;

        return wrapper;
    }
});
