 
const personalityData = {
    dog: [
        { icon: "fa-smile-beam", text: "I need training how to sit nicely (and then I can master the rest)" },
        { icon: "fa-smile-beam", text: "I love children so I don't mind children in my new home" },
        { icon: "fa-walking", text: "I love being outdoor so make sure you walk me daily" },
        { icon: "fa-user-friends", text: "I am friendly so you don't need to always tie me" },
        { icon: "fa-bone", text: "I love playing with toys so buy me nice ones" }
    ],
    cat: [
        { icon: "fa-moon", text: "I am quiet and love to sleep in sunny spots all day" },
        { icon: "fa-fish", text: "I am a picky eater, I only love high-quality treats" },
        { icon: "fa-feather", text: "I love chasing feathers and laser pointers" },
        { icon: "fa-couch", text: "I prefer staying indoors where it's safe and cozy" },
        { icon: "fa-cat", text: "I am very independent but love occasional head scratches" }
    ]
};

 
document.addEventListener('DOMContentLoaded', () => {
    
  
    const viewButtons = document.querySelectorAll('.view-btn');
    viewButtons.forEach((btn, index) => {
        btn.addEventListener('click', function() {
            const card = this.closest('.pet-card');
            const name = card.querySelector('.pet-name').innerText;
            const details = card.querySelector('.pet-details').innerText;
            
            let imgUrl = "";
            const bgImg = card.querySelector('.pet-image').style.backgroundImage;
            if (bgImg) {
                imgUrl = bgImg.slice(5, -2).replace(/"/g, "");
            }
            
            const id = "ANIS-00" + (index + 1);
            openDetails(name, details, imgUrl, id);
        });
    });
 
    const addBtn = document.querySelector('.add-button');
    if(addBtn) {
        addBtn.onclick = openAddModal;
    }

    
    document.addEventListener('click', (e) => {
        if (e.target && e.target.classList.contains('choice-btn')) {
            const parentGroup = e.target.closest('.button-group');
            if(parentGroup) {
                parentGroup.querySelectorAll('.choice-btn').forEach(btn => btn.classList.remove('active-choice'));
                e.target.classList.add('active-choice');
            }
        }
    });
});

 
function openDetails(name, details, img, id) {
    if(document.querySelector('.adoption-callout')) document.querySelector('.adoption-callout').style.display = 'none';
    if(document.querySelector('.adoption-content')) document.querySelector('.adoption-content').style.display = 'none';
    if(document.getElementById('main-adoption')) document.getElementById('main-adoption').style.display = 'none';

    const detailPage = document.getElementById('pet-detail-page');
    if(detailPage) detailPage.style.display = 'block';

    document.getElementById('p-name').innerText = name;
    document.getElementById('p-meet-name').innerText = name;
    document.getElementById('p-sub-details').innerText = details;
    document.getElementById('p-main-img').src = img;
    document.getElementById('p-age').innerText = details.split('•')[0] || "1 Year";
    document.getElementById('p-id').innerText = id;

    const type = details.toLowerCase().includes('dog') ? 'dog' : 'cat';
    const container = document.getElementById('personality-container');
    
    if(container && personalityData[type]) {
        container.innerHTML = personalityData[type].map(item => `
            <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 15px;">
                <div style="background: #FFF0EB; min-width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 50%; color: #ed5528;">
                    <i class="fas ${item.icon}"></i>
                </div>
                <p style="margin:0; font-size: 1rem; color: #444;">${item.text}</p>
            </div>
        `).join('');
    }
    window.scrollTo(0, 0);
}

 
function closeDetails() {
    console.log("Close details executed");  

 
    if(document.querySelector('.adoption-callout')) document.querySelector('.adoption-callout').style.display = 'flex';
    if(document.querySelector('.adoption-content')) document.querySelector('.adoption-content').style.display = 'flex';
    if(document.getElementById('main-adoption')) document.getElementById('main-adoption').style.display = 'block';

    
    if(document.getElementById('pet-detail-page')) document.getElementById('pet-detail-page').style.display = 'none';
    if(document.getElementById('adoption-form-page')) document.getElementById('adoption-form-page').style.display = 'none';
    if(document.getElementById('success-modal')) document.getElementById('success-modal').style.display = 'none';
    
    window.scrollTo(0, 0);
}

 
function openAddModal() {
    const modal = document.getElementById('add-animal-modal');
    if(modal) modal.style.display = 'flex';
}

function closeAddModal() {
    const modal = document.getElementById('add-animal-modal');
    if(modal) modal.style.display = 'none';
}

 
function openAdoptionForm() {
    if(document.getElementById('pet-detail-page')) document.getElementById('pet-detail-page').style.display = 'none';
    if(document.getElementById('adoption-form-page')) document.getElementById('adoption-form-page').style.display = 'block';
    window.scrollTo(0, 0);
}

function showSuccessMessage() {
    if(document.getElementById('adoption-form-page')) document.getElementById('adoption-form-page').style.display = 'none';
    if(document.getElementById('add-animal-modal')) document.getElementById('add-animal-modal').style.display = 'none';
    const successModal = document.getElementById('success-modal');
    if(successModal) successModal.style.display = 'flex';
}

function closeSuccessModal() {
    closeDetails();
}

 
function previewImage(event) {
    const reader = new FileReader();
    const imageField = document.getElementById("image-preview");
    const wrapper = document.getElementById("image-preview-wrapper");
    reader.onload = function() {
        if (reader.readyState === 2) {
            imageField.src = reader.result;
            wrapper.style.display = "block";
        }
    }
    if (event.target && event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
    }
}

 
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.style.display = 'none';
    
        if(event.target.id === 'success-modal') closeDetails();
    }
};

