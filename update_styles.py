import os
import glob
import re

base_dir = r'c:\xampp\htdocs\data_mutu\resources\views'
blade_files = glob.glob(os.path.join(base_dir, '**', '*.blade.php'), recursive=True)

replacements = [
    # Cards / Panels
    ('bg-white rounded-xl shadow-sm border border-slate-200', 'glass-panel'),
    ('bg-white rounded-2xl shadow-sm border border-slate-200', 'glass-panel'),
    ('bg-white rounded-lg shadow-sm border border-slate-200', 'glass-panel'),
    ('bg-white shadow-sm sm:rounded-lg', 'glass-panel'),
    ('bg-white overflow-hidden shadow-sm sm:rounded-lg', 'glass-panel overflow-hidden'),
    
    # Inputs
    ('border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 w-full', 'glass-input'),
    ('border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full', 'glass-input'),
    ('bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full', 'glass-input'),
    ('shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full', 'glass-input'),
    ('border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm', 'glass-input'),
    
    # Buttons
    ('bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition-colors', 'btn-brand'),
    ('bg-blue-600 hover:bg-blue-700 text-white font-medium', 'btn-brand'),
    ('bg-blue-500 hover:bg-blue-600 text-white font-bold', 'btn-brand'),
    ('bg-blue-600 hover:bg-blue-700 text-white font-bold', 'btn-brand'),
    ('bg-blue-600 text-white hover:bg-blue-700', 'btn-brand'),
    ('bg-indigo-600 text-white hover:bg-indigo-700', 'btn-brand'),
    ('bg-indigo-600 hover:bg-indigo-700 text-white font-bold', 'btn-brand'),
    ('bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 font-bold py-2 px-4 rounded-lg transition-colors', 'btn-white'),
    ('bg-white text-slate-700 border border-slate-200 hover:bg-slate-50', 'btn-white'),
    ('bg-gray-200 hover:bg-gray-300 text-gray-800', 'btn-white'),
    
    # Tables
    ('bg-slate-50 border-b border-slate-200', 'table-header'),
    ('bg-gray-50 border-b', 'table-header'),
    ('text-left text-xs font-medium text-slate-500 uppercase tracking-wider', 'text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest'),
    ('hover:bg-slate-50', 'table-row'),
    
    # Text
    ('text-2xl font-bold text-slate-800', 'text-2xl font-extrabold text-slate-800 tracking-tight'),
    ('text-xl font-bold text-slate-800', 'text-xl font-extrabold text-slate-800'),
    ('text-lg font-bold text-slate-800', 'text-lg font-extrabold text-slate-800'),
]

for filepath in blade_files:
    if 'layouts' in filepath or 'auth' in filepath or 'kelola_admin' in filepath or 'dashboard' in filepath:
        continue # Skip already styled core files
        
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()
        
    original_content = content
    for old, new in replacements:
        content = content.replace(old, new)
        
    # Regex to catch variations of panels
    content = re.sub(r'<div class="([^"]*?)bg-white([^"]*?)shadow([^"]*?)">', r'<div class="\1 glass-panel \2 \3">', content)
    # clean up double glass-panel
    content = content.replace('glass-panel glass-panel', 'glass-panel')
    # clean up background white if glass-panel is applied
    content = content.replace('glass-panel bg-white', 'glass-panel')
    content = content.replace('glass-panel  bg-white', 'glass-panel')
    
    if content != original_content:
        with open(filepath, 'w', encoding='utf-8') as f:
            f.write(content)
        print(f'Updated: {filepath}')

print('Mass styling update complete.')
