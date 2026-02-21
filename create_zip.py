import zipfile
import os

def create_zip(zip_name, source_dir):
    with zipfile.ZipFile(zip_name, 'w', zipfile.ZIP_DEFLATED) as zipf:
        for root, dirs, files in os.walk(source_dir):
            for file in files:
                if file == zip_name or file == 'create_zip.py':
                    continue
                file_path = os.path.join(root, file)
                arcname = os.path.relpath(file_path, source_dir)
                zipf.write(file_path, arcname)
    print(f"Zip file '{zip_name}' created successfully.")

if __name__ == "__main__":
    create_zip('swahili-translator-theme.zip', '.')
