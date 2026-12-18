<?php

/*
 * Words that strangers may not use in public games, in nicknames or answers. Letter case, accents, look-alike digits and
 * spaced-out letters do not matter. Words with an ordinary meaning that trivia needs are allowed on purpose: bird names
 * (tit, booby, shag, cock), animals (ass, bitch), anatomy and biology (sex, penis, anus), and names (Moby Dick).
 * The list is a first line only. Reports catch what it misses.
 */
return [

    // Blocked when a word begins with one of these, in every room.
    'beginnings' => [
        'fuck', 'motherfuck', 'cocksuck', 'dickhead', 'blowjob', 'handjob', 'deepthroat', 'jerkoff', 'whore', 'slut',
        'porn', 'hentai', 'rapist', 'pedophil', 'paedophil', 'molest', 'nigger', 'faggot', 'tranny', 'wetback',
        'qəhbə', 'fahişə', 'gicdıllaq', 'peysər', 'siktir', 'sikdir', 'sikdim', 'sikim', 'sikər', 'sikiş', 'götveren',
        'götvərən', 'amcıq', 'oğraş', 'pidor', 'pidar', 'blyat', 'blyad', 'pizd', 'dolbayob', 'dalbayob', 'yobani',
    ],

    // Blocked only as a whole word, and only in rooms of that language. Many are ordinary in the other one, such as "got".
    'words' => [
        'en' => [
            'shit', 'shits', 'shitty', 'bullshit', 'asshole', 'assholes', 'arsehole', 'bitches', 'cunt', 'cunts', 'pussy',
            'dildo', 'tits', 'boobs', 'sexy', 'raped', 'nudes', 'wank', 'wanker', 'twat', 'fag', 'fags', 'dyke', 'kike',
            'gook', 'spic', 'paki', 'nigga', 'niggas', 'retard', 'retarded', 'heil', 'kys', 'fck', 'fcking', 'fuk', 'fuking',
        ],
        'az' => [
            'sik', 'siki', 'sikə', 'göt', 'götü', 'götə', 'götün', 'götünə', 'am', 'amı', 'amına', 'amını', 'pox', 'poxu',
            'bic', 'dıllaq', 'dıllağ', 'daşşaq', 'daşşağ', 'suka', 'xuy', 'petux',
        ],
    ],

];
