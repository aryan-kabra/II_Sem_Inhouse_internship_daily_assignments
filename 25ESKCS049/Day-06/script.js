$(document).ready(function() {
    const apiUrl = 'https://jsonplaceholder.typicode.com/posts';

    fetch(apiUrl)
        .then(response => {
            if (!response.ok) {
                throw new Error("Network response was not ok");
            }
            return response.json();
        })
        .then(posts => {
            $("#loading").remove();
            let html = "";
            const limitedPosts = posts.slice(0, 20);
            
            $("#card-badge").text(`${limitedPosts.length} Posts`);

            limitedPosts.forEach(post => {
                html += `
                <div class="col-md-6 card-item">
                    <div class="card shadow-sm h-100 custom-card">
                        <div class="card-body">
                            <span class="text-uppercase text-muted small fw-bold">Post #${post.id}</span>
                            <h4 class="card-title text-capitalize mt-1">${post.title}</h4>
                            
                            <button class="btn btn-outline-primary btn-sm mt-2 btn-toggle-details">
                                Read Content
                            </button>
                            
                            <div class="details mt-3" style="display:none;">
                                <p class="card-text text-secondary text-capitalize">${post.body}</p>
                            </div>
                        </div>
                    </div>
                </div>`;
            });

            $("#container").html(html);
        })
        .catch(error => {
            console.error("Error fetching data:", error);
            $("#container").html(`
                <div class="col-12">
                    <div class="alert alert-danger text-center shadow-sm" role="alert">
                        <h4 class="alert-heading">Oops! Something went wrong</h4>
                        <p class="mb-0">Failed to fetch the resource feed. Please check your connection or try again later.</p>
                    </div>
                </div>
            `);
            $("#card-badge").text("Error");
        });

    $(document).on("click", ".btn-toggle-details", function(){
        $(this).next(".details").slideToggle(200);
        
        const isHidden = $(this).next(".details").is(":hidden");
        $(this).text(isHidden ? "Read Content" : "Close Content");
    });

    $("#search").keyup(function(){
        let val = $(this).val().toLowerCase();
        let visibleCount = 0;

        $(".card-item").each(function(){
            let title = $(this).find("h4").text().toLowerCase();
            let body = $(this).find(".card-text").text().toLowerCase();
            
            if(title.includes(val) || body.includes(val)){
                $(this).show(); 
                visibleCount++;
            } else {
                $(this).hide(); 
            }
        });

        $("#card-badge").text(`${visibleCount} Posts`);
    });
});