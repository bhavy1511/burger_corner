function submitReview() {

    let review = document.getElementById("review").value;

    let reviews = JSON.parse(localStorage.getItem("reviews")) || [];

    reviews.push(review);

    localStorage.setItem("reviews", JSON.stringify(reviews));

    alert("Review submitted");

}