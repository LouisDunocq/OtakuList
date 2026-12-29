import os
import json
import urllib.request
import urllib.parse
import time

# Création des dossiers locaux dans Laravel
os.makedirs('public/images/anime', exist_ok=True)
os.makedirs('public/images/manga', exist_ok=True)

raw_data = [
    {"titre_original": "進撃の巨人 (Shingeki no Kyojin)", "titre_francais": "L'Attaque des Titans", "auteur": "Hajime Isayama", "annee": 2009, "statut": "Terminé", "studio": "Wit Studio / MAPPA", "tomes": 34, "episodes": 89, "genres": ["Action", "Dark Fantasy", "Mystère"]},
    {"titre_original": "ONE PIECE", "titre_francais": "One Piece", "auteur": "Eiichiro Oda", "annee": 1997, "statut": "En cours", "studio": "Toei Animation", "tomes": 110, "episodes": 1100, "genres": ["Aventure", "Action", "Fantasy"]},
    {"titre_original": "DEATH NOTE", "titre_francais": "Death Note", "auteur": "Tsugumi Ōba / Takeshi Obata", "annee": 2003, "statut": "Terminé", "studio": "Madhouse", "tomes": 12, "episodes": 37, "genres": ["Thriller psychologique", "Supernaturel"]},
    {"titre_original": "鬼滅の刃 (Kimetsu no Yaiba)", "titre_francais": "Demon Slayer", "auteur": "Koyoharu Gotōge", "annee": 2016, "statut": "Terminé", "studio": "ufotable", "tomes": 23, "episodes": 63, "genres": ["Action", "Historique", "Supernaturel"]},
    {"titre_original": "FULLMETAL ALCHEMIST", "titre_francais": "Fullmetal Alchemist: Brotherhood", "auteur": "Hiromu Arakawa", "annee": 2001, "statut": "Terminé", "studio": "Bones", "tomes": 27, "episodes": 64, "genres": ["Aventure", "Steampunk", "Action"]},
    {"titre_original": "呪術廻戦 (Jujutsu Kaisen)", "titre_francais": "Jujutsu Kaisen", "auteur": "Gege Akutami", "annee": 2018, "statut": "Terminé", "studio": "MAPPA", "tomes": 27, "episodes": 47, "genres": ["Action", "Dark Fantasy", "Surnaturel"]},
    {"titre_original": "NARUTO", "titre_francais": "Naruto", "auteur": "Masashi Kishimoto", "annee": 1999, "statut": "Terminé", "studio": "Studio Pierrot", "tomes": 72, "episodes": 720, "genres": ["Action", "Arts martiaux", "Aventure"]},
    {"titre_original": "僕のヒーローアカデミア (Boku no Hero Academia)", "titre_francais": "My Hero Academia", "auteur": "Kōhei Horikoshi", "annee": 2014, "statut": "Terminé", "studio": "Bones", "tomes": 42, "episodes": 150, "genres": ["Action", "Super-héros", "Scolaire"]},
    {"titre_original": "チェンソーマン (Chainsaw Man)", "titre_francais": "Chainsaw Man", "auteur": "Tatsuki Fujimoto", "annee": 2018, "statut": "En cours", "studio": "MAPPA", "tomes": 18, "episodes": 12, "genres": ["Action", "Gore", "Dark Fantasy"]},
    {"titre_original": "HUNTER×HUNTER", "titre_francais": "Hunter x Hunter", "auteur": "Yoshihiro Togashi", "annee": 1998, "statut": "En cours", "studio": "Madhouse", "tomes": 38, "episodes": 148, "genres": ["Aventure", "Action", "Fantasy"]},
    {"titre_original": "BLEACH", "titre_francais": "Bleach", "auteur": "Tite Kubo", "annee": 2001, "statut": "Terminé", "studio": "Studio Pierrot", "tomes": 74, "episodes": 392, "genres": ["Action", "Surnaturel", "Aventure"]},
    {"titre_original": "DRAGON BALL", "titre_francais": "Dragon Ball", "auteur": "Akira Toriyama", "annee": 1984, "statut": "Terminé", "studio": "Toei Animation", "tomes": 42, "episodes": 444, "genres": ["Arts martiaux", "Aventure", "Science-fiction"]},
    {"titre_original": "SPY×FAMILY", "titre_francais": "Spy x Family", "auteur": "Tatsuya Endō", "annee": 2019, "statut": "En cours", "studio": "Wit Studio / CloverWorks", "tomes": 14, "episodes": 37, "genres": ["Comédie", "Espionnage", "Tranche de vie"]},
    {"titre_original": "葬送のフリーレン (Sōsō no Frieren)", "titre_francais": "Frieren", "auteur": "Kanehito Yamada / Tsukasa Abe", "annee": 2020, "statut": "En cours", "studio": "Madhouse", "tomes": 13, "episodes": 28, "genres": ["Fantasy", "Aventure", "Tranche de vie"]},
    {"titre_original": "カウボーイビバップ (Cowboy Bebop)", "titre_francais": "Cowboy Bebop", "auteur": "Hajime Yatate / Shin'ichirō Watanabe", "annee": 1998, "statut": "Terminé", "studio": "Sunrise", "tomes": 3, "episodes": 26, "genres": ["Science-fiction", "Neo-noir", "Espace"]},
    {"titre_original": "新世紀エヴァンゲリオン (Shin Seiki Evangerion)", "titre_francais": "Neon Genesis Evangelion", "auteur": "Hideaki Anno", "annee": 1995, "statut": "Terminé", "studio": "Gainax", "tomes": 14, "episodes": 26, "genres": ["Mecha", "Psychologique", "Science-fiction"]},
    {"titre_original": "MONSTER", "titre_francais": "Monster", "auteur": "Naoki Urasawa", "annee": 1994, "statut": "Terminé", "studio": "Madhouse", "tomes": 18, "episodes": 74, "genres": ["Thriller policier", "Psychologique", "Mystère"]},
    {"titre_original": "ベルセルク (Berserk)", "titre_francais": "Berserk", "auteur": "Kentaro Miura", "annee": 1989, "statut": "En cours", "studio": "OLM / GEMBA", "tomes": 42, "episodes": 36, "genres": ["Dark Fantasy", "Gore", "Action"]},
    {"titre_original": "ヴィンランド・サガ (Vinland Saga)", "titre_francais": "Vinland Saga", "auteur": "Makoto Yukimura", "annee": 2005, "statut": "En cours", "studio": "Wit Studio / MAPPA", "tomes": 28, "episodes": 48, "genres": ["Historique", "Action", "Drame"]},
    {"titre_original": "ハイキュー!! (Haikyū!!)", "titre_francais": "Haikyu!!", "auteur": "Haruichi Furudate", "annee": 2012, "statut": "Terminé", "studio": "Production I.G", "tomes": 45, "episodes": 85, "genres": ["Sport", "Comédie", "Scolaire"]},
    {"titre_original": "STEINS;GATE", "titre_francais": "Steins;Gate", "auteur": "5pb. / Nitroplus", "annee": 2011, "statut": "Terminé", "studio": "White Fox", "tomes": 3, "episodes": 24, "genres": ["Science-fiction", "Voyage temporel", "Thriller"]},
    {"titre_original": "モブサイコ100 (Mob Saiko Hyaku)", "titre_francais": "Mob Psycho 100", "auteur": "ONE", "annee": 2012, "statut": "Terminé", "studio": "Bones", "tomes": 16, "episodes": 37, "genres": ["Action", "Comédie", "Surnaturel"]},
    {"titre_original": "東京喰種 (Tōkyō Gūru)", "titre_francais": "Tokyo Ghoul", "auteur": "Sui Ishida", "annee": 2011, "statut": "Terminé", "studio": "Studio Pierrot", "tomes": 30, "episodes": 48, "genres": ["Dark Fantasy", "Horreur", "Action"]},
    {"titre_original": "Code Geass 反逆のルルーシュ", "titre_francais": "Code Geass: Lelouch of the Rebellion", "auteur": "Gorō Taniguchi / Ichirō Ōkouchi", "annee": 2006, "statut": "Terminé", "studio": "Sunrise", "tomes": 8, "episodes": 50, "genres": ["Mecha", "Stratégie", "Psychologique"]},
    {"titre_original": "ジョジョの奇妙な冒険 (JoJo no Kimyō na Bōken)", "titre_francais": "JoJo's Bizarre Adventure", "auteur": "Hirohiko Araki", "annee": 1987, "statut": "En cours", "studio": "David Production", "tomes": 134, "episodes": 190, "genres": ["Action", "Aventure", "Surnaturel"]},
    {"titre_original": "ONE PUNCH-MAN", "titre_francais": "One-Punch Man", "auteur": "ONE / Yusuke Murata", "annee": 2012, "statut": "En cours", "studio": "Madhouse / J.C.Staff", "tomes": 31, "episodes": 24, "genres": ["Action", "Comédie", "Parodie"]},
    {"titre_original": "薬屋のひとりごと (Kusuriya no Hitorigoto)", "titre_francais": "Les Carnets de l'apothicaire", "auteur": "Natsu Hyūga", "annee": 2017, "statut": "En cours", "studio": "TOHO Animation Studio / OLM", "tomes": 13, "episodes": 24, "genres": ["Historique", "Mystère", "Drame"]}
]

def fetch_image_url(query, media_type):
    url = f"https://kitsu.io/api/edge/{media_type}?filter[text]={urllib.parse.quote(query)}&page[limit]=1"
    req = urllib.request.Request(url, headers={'Accept': 'application/vnd.api+json', 'User-Agent': 'Mozilla/5.0'})
    try:
        with urllib.request.urlopen(req) as response:
            data = json.loads(response.read().decode())
            if data['data']:
                return data['data'][0]['attributes']['posterImage']['original']
    except Exception as e:
        print(f"Erreur pour {query} ({media_type}) : {e}")
    return None

def download_image(img_url, save_path):
    if not img_url:
        return False
    try:
        req = urllib.request.Request(img_url, headers={'User-Agent': 'Mozilla/5.0'})
        with urllib.request.urlopen(req) as resp, open(save_path, 'wb') as f:
            f.write(resp.read())
        return True
    except Exception as e:
        print(f"Échec téléchargement {img_url} : {e}")
        return False

final_json = []

for item in raw_data:
    clean_name = "".join([c if c.isalnum() else "_" for c in item["titre_francais"]]).lower()
    print(f"Traitement de : {item['titre_francais']}...")
    
    # Recherche et téléchargement Anime
    anime_url = fetch_image_url(item["titre_francais"], "anime")
    anime_filename = f"images/anime/{clean_name}.jpg"
    download_image(anime_url, f"public/{anime_filename}")
    time.sleep(0.3) # Respect de l'API
    
    # Recherche et téléchargement Manga
    manga_url = fetch_image_url(item["titre_francais"], "manga")
    manga_filename = f"images/manga/{clean_name}.jpg"
    download_image(manga_url, f"public/{manga_filename}")
    time.sleep(0.3)

    final_json.append({
        "titre_original": item["titre_original"],
        "titre_francais": item["titre_francais"],
        "type": "Manga / Anime",
        "genre": item["genres"],
        "auteur": item["auteur"],
        "annee_parution": item["annee"],
        "statut": item["statut"],
        "studio_animation": item["studio"],
        "nombre_tomes": item["tomes"],
        "nombre_episodes": item["episodes"],
        "image_anime": f"/{anime_filename}",
        "image_manga": f"/{manga_filename}"
    })

# Sauvegarde automatique du fichier oeuvres.json au bon endroit
os.makedirs('database/seeders/data', exist_ok=True)
with open('database/seeders/data/oeuvres.json', 'w', encoding='utf-8') as f:
    json.dump(final_json, f, indent=4, ensure_ascii=False)

print("\n Terminé ! Toutes les images ont été téléchargées localement et le fichier oeuvres.json a été généré avec succès !")