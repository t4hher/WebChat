const searchBar=document.querySelector(".users .search input");
const searchBtn=document.querySelector(".users .search button");
const userList=document.querySelector(".users .users-list");

// show & hide searchbar -- AJAX
searchBtn.onclick=()=>{
    searchBar.classList.toggle("active");
    searchBar.focus();
    searchBtn.classList.toggle("active");
    searchBar.value="";
}


// search feature -- AJAX
searchBar.onkeyup=()=>{
    let searchValue=searchBar.value;

    let xhr=new XMLHttpRequest();

    // send $searchValue to search.php to complete the search operation
    xhr.open("POST","php/search.php",true);
    xhr.setRequestHeader("Content-type","application/x-www-form-urlencoded");
    xhr.send("searchValue="+searchValue);

    // when request is loaded and done the reponse will display
    xhr.onload=()=>{
        if(xhr.readyState===XMLHttpRequest.DONE){
            if(xhr.status===200){
                let data=xhr.response;
                userList.innerHTML=data;
                
            }
        }
    }
}


// display users -- AJAX
setInterval(() => {
    let xhr=new XMLHttpRequest();

    // get users.php output
    xhr.open("GET","php/users.php",true);

    // when request is loaded and done the reponse will display
    xhr.onload=()=>{
        if(xhr.readyState===XMLHttpRequest.DONE){
            if(xhr.status===200){
                let data=xhr.response;
                if(searchBar.value==""){
                    userList.innerHTML=data
                }
                
            }
        }
    }
    xhr.send();
}, 500);