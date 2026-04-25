/*document.getElementById("btnPDF").addEventListener("click", async () => {

  const element = document.getElementById("zonePDF");

  const options = {
    margin: 5,
    filename: 'android_safe.pdf',
    image: { type: 'jpeg', quality: 0.8 },
    html2canvas: {
      scale: 1,          // 🔑 CRITIQUE
      useCORS: true,
      backgroundColor: '#ffffff'
    },
    jsPDF: {
      unit: 'mm',
      format: 'a4',
      orientation: 'landscape' // ou portrait
    }
  };

  await html2pdf().set(options).from(element).save();
});*/
document.getElementById("btnPDF").addEventListener("click",()=>{
	window.print();
});