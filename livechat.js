document.addEventListener("DOMContentLoaded", function () {
  "use strict";

  const chatOpenBtn  = document.getElementById("chatOpenBtn");
  const chatOverlay  = document.getElementById("chatOverlay");
  const chatCloseBtn = document.getElementById("chatCloseBtn");
  const chatMessages = document.getElementById("chatMessages");
  const chatTyping   = document.getElementById("chatTyping");
  const chatInput    = document.getElementById("chatInput");
  const chatSendBtn  = document.getElementById("chatSendBtn");

  const responses = [
    {
      keywords: ["hello", "hi", "hey", "howdy", "greetings", "good morning", "good evening"],
      reply: "Hey there! Welcome to EmojiKitchen support! How can I help you today? Feel free to ask about emoji combos, how the site works, or anything else!"
    },
    {
      keywords: ["how", "work", "use", "start", "begin", "combine", "mix"],
      reply: "Using EmojiKitchen is super easy!\n\n1. Pick your first emoji from the grid\n2. Pick a second emoji\n3. Your combo appears instantly!\n\nYou can also copy or download your creation. Try the Randomize button for surprise combos!"
    },
    {
      keywords: ["combo", "combination", "not working", "no result", "not found", "error", "broken"],
      reply: "Not all emoji pairs have a kitchen combo — Google only supports certain combinations.\n\nTry these tips:\n- Pick a more common emoji like a smiley or heart\n- Use the Randomize button for guaranteed combos\n- Dimmed emojis mean no combo available with your selection"
    },
    {
      keywords: ["download", "save", "keep", "store"],
      reply: "Downloading is easy!\n\nClick the download button below any combo image to save it to your device. You can also click the main result image to copy it to your clipboard!"
    },
    {
      keywords: ["copy", "clipboard", "share"],
      reply: "To copy an emoji combo:\n\nClick directly on the combo image in the result area — it auto-copies to your clipboard! You will see a confirmation toast. Then paste it anywhere you like!"
    },
    {
      keywords: ["random", "randomize", "surprise", "shuffle", "dice"],
      reply: "Love the randomizer!\n\nClick the blue dice button to get a totally random emoji combo. It always picks combinations that actually work, so no dead ends!"
    },
    {
      keywords: ["all combos", "all combinations", "every combo", "show all"],
      reply: "Check out the ALL COMBOS button!\n\n1. Select any emoji first\n2. Click the orange ALL COMBOS button\n3. See every possible combo for that emoji!\n\nYou can even download all of them at once."
    },
    {
      keywords: ["contact", "email", "reach", "support", "help", "team", "staff"],
      reply: "You can reach the EmojiKitchen team at:\n\nemojikitchencombo@gmail.com\n\nFor quick questions, I am here 24/7! For detailed issues or business inquiries, email is the best way to go."
    },
    {
      keywords: ["social", "twitter", "facebook", "follow", "instagram"],
      reply: "Follow us on social media!\n\nTwitter/X: x.com/EmojiKitchens\nFacebook: facebook.com/emojikitchens\n\nStay updated with the latest emoji combos and news!"
    },
    {
      keywords: ["business", "partnership", "collab", "advertise", "sponsor", "promote"],
      reply: "Interested in partnering with EmojiKitchen?\n\nPlease reach out to us at:\nemojikitchencombo@gmail.com\n\nOur team will get back to you as soon as possible!"
    },
    {
      keywords: ["slow", "loading", "load", "speed", "lag", "freeze", "stuck"],
      reply: "Loading issues? Here are some quick fixes:\n\n- Refresh the page (Ctrl+R or Cmd+R)\n- Check your internet connection\n- Clear your browser cache\n- Try a different browser (Chrome works best)\n\nIf the issue persists, email us at emojikitchencombo@gmail.com"
    },
    {
      keywords: ["mobile", "phone", "iphone", "android", "tablet", "app"],
      reply: "EmojiKitchen works on mobile too!\n\nJust open the website in your mobile browser. The layout adjusts automatically for smaller screens. No app download needed!"
    },
    {
      keywords: ["what is", "about", "emoji kitchen", "what does"],
      reply: "EmojiKitchen is a fun tool powered by Google's Emoji Kitchen!\n\nYou can mix and combine emojis to create unique hybrid images. Pick two emojis, see the magic happen, then copy or download your creations to use anywhere!"
    },
    {
      keywords: ["free", "cost", "price", "pay", "subscription"],
      reply: "EmojiKitchen is 100% free to use!\n\nNo sign-up, no subscription, no hidden fees. Just visit the site and start mixing emojis right away!"
    },
    {
      keywords: ["thank", "thanks", "awesome", "great", "amazing", "love", "nice"],
      reply: "Aww, thank you so much! We are so glad you are enjoying EmojiKitchen! Feel free to share it with your friends. If you ever need help, we are always here!"
    },
    {
      keywords: ["bye", "goodbye", "see you", "later", "cya", "exit"],
      reply: "Goodbye! Thanks for visiting EmojiKitchen. Come back anytime for more emoji fun!"
    },
    {
      keywords: ["google", "powered", "technology", "behind"],
      reply: "EmojiKitchen uses Google's Emoji Kitchen technology — the same engine that powers emoji combos in Google's Gboard keyboard!\n\nWe have built a fun web interface so anyone can access these combos without needing the Gboard app."
    }
  ];

  const fallbackReplies = [
    "Hmm, I am not sure about that one! For detailed help, email us at emojikitchencombo@gmail.com and our team will assist you.",
    "That is a great question! I do not have a specific answer for that, but you can reach our team at emojikitchencombo@gmail.com",
    "I am still learning! For this type of question, please email emojikitchencombo@gmail.com — our team is happy to help!",
    "Not sure I can answer that perfectly! Try emailing us at emojikitchencombo@gmail.com for a more detailed response."
  ];

  let fallbackIndex = 0;

  function getBotReply(input) {
    const lower = input.toLowerCase();
    for (var i = 0; i < responses.length; i++) {
      var item = responses[i];
      for (var j = 0; j < item.keywords.length; j++) {
        if (lower.indexOf(item.keywords[j]) !== -1) {
          return item.reply;
        }
      }
    }
    var reply = fallbackReplies[fallbackIndex % fallbackReplies.length];
    fallbackIndex++;
    return reply;
  }

  chatOpenBtn.addEventListener("click", function () {
    chatOverlay.classList.add("open");
    chatInput.focus();
  });

  chatCloseBtn.addEventListener("click", function () {
    chatOverlay.classList.remove("open");
  });

  chatOverlay.addEventListener("click", function (e) {
    if (e.target === chatOverlay) {
      chatOverlay.classList.remove("open");
    }
  });

  chatInput.addEventListener("keydown", function (e) {
    if (e.key === "Enter" && !e.shiftKey) {
      e.preventDefault();
      sendMessage();
    }
  });

  chatSendBtn.addEventListener("click", sendMessage);

  chatInput.addEventListener("input", function () {
    chatInput.style.height = "auto";
    chatInput.style.height = Math.min(chatInput.scrollHeight, 90) + "px";
  });

  function sendMessage() {
    var text = chatInput.value.trim();
    if (!text) return;

    appendMessage("user", text);
    chatInput.value = "";
    chatInput.style.height = "auto";
    setInputDisabled(true);
    showTyping(true);

    var delay = 800 + Math.random() * 1000;
    setTimeout(function () {
      var reply = getBotReply(text);
      showTyping(false);
      appendMessage("bot", reply);
      setInputDisabled(false);
      chatInput.focus();
    }, delay);
  }

  function appendMessage(role, text) {
    var msgDiv = document.createElement("div");
    msgDiv.classList.add("chat-msg", role);

    var bubble = document.createElement("div");
    bubble.classList.add("chat-bubble");
    bubble.style.whiteSpace = "pre-line";
    bubble.innerText = text;

    msgDiv.appendChild(bubble);
    chatMessages.appendChild(msgDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
  }

  function showTyping(visible) {
    chatTyping.classList.toggle("show", visible);
    chatMessages.scrollTop = chatMessages.scrollHeight;
  }

  function setInputDisabled(disabled) {
    chatInput.disabled = disabled;
    chatSendBtn.disabled = disabled;
  }

});