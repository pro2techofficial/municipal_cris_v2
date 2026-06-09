document.addEventListener("DOMContentLoaded", function(){
    const line = document.getElementById("registrationChart");
    if(line){
        new Chart(line, {
            type: "line",
            data: {
                labels: ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
                datasets: [
                    {label:"Birth", data:[120,138,172,150,163,250,234,241,250,232,228,251], borderColor:"#0d6efd", backgroundColor:"#0d6efd", tension:.35},
                    {label:"Marriage", data:[76,81,90,78,82,115,108,120,110,102,118,109], borderColor:"#ff7900", backgroundColor:"#ff7900", tension:.35},
                    {label:"Death", data:[35,55,61,52,47,47,65,55,59,78,72,84], borderColor:"#004b93", backgroundColor:"#004b93", tension:.35}
                ]
            },
            options:{responsive:true, plugins:{legend:{position:"top"}}}
        });
    }

    const doughnut = document.getElementById("requestChart");
    if(doughnut){
        new Chart(doughnut, {
            type: "doughnut",
            data: {
                labels:["Pending","Under Verification","Approved","For Payment","For Printing","Ready for Release","Released"],
                datasets:[{
                    data: window.requestStatusData || [23,12,35,8,6,10,45],
                    backgroundColor:["#ff7900","#0d6efd","#37c871","#ffc107","#6f42c1","#4db6ac","#004b93"]
                }]
            },
            options:{responsive:true, plugins:{legend:{display:false}}}
        });
    }
});
