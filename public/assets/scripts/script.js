$(document).ready(function () {

  var audio = document.getElementById("audio");
  var audioSource = document.getElementById("audioSource");
  var audioSelect = document.getElementById("audioSelect");
  var selectedAudio = "";

  var requestData = [
      { time: 5, question: "How is the audio?", type: "text", select_id: 1 },
      { time: 10, question: "So far, what is the audio about?", type: "checkbox", select_id: 1 },
      { time: 15, question: "Do you find the audio interesting?", type: "textarea", select_id: 1 },
      { time: 30, question: "What is the key message of the audio?", type: "options", select_id: 1 },

      { time: 5, question: "How does this audio make you feel?", type: "text", select_id: 2 },
      { time: 10, question: "What do you think will happen next?", type: "checkbox", select_id: 2 },
      { time: 15, question: "Does this remind you of something?", type: "textarea", select_id: 2 },
      { time: 30, question: "What is the most interesting part so far?", type: "options", select_id: 2 }
  ];

  audioSelect.addEventListener("change", function() {
    console.log($(this).val()); //value of the select option value
  });


});
